<?php

namespace App\Services;

use App\Events\Manager\Divisions\LeagueTeamsPaymentEvent;
use App\Mail\Manager\Divisions\LeaguePaymentByOtherMail;
use App\Models\Consumer;
use App\Models\Division;
use App\Models\DivisionPaymentDetail;
use App\Models\DivisionPaymentSelectedTeam;
use App\Models\DivisionTeam;
use App\Models\Season;
use App\Models\User;
use App\Support\Payments;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\InvalidRequestException;
use Stripe\PaymentIntent;
use Stripe\StripeClient;

/**
 * Paying for teams with Stripe. The price always comes from the league, never from the browser,
 * and a team only counts as paid after Stripe itself has said that the money is in.
 */
class StripePaymentService
{
    const BUSY = 'Another payment for one of these teams is still being checked. Please try again in a few minutes.';

    /**
     * The places in the league that still have to be paid for.
     */
    public function unpaidPlaces(Division $division)
    {
        return DivisionTeam::with('team.consumer.user')
            ->where('division_id', $division->id)
            ->where('season_id', Season::getLatestSeason())
            ->whereHas('team', function ($query) {
                $query->approve();
            })
            ->orderBy('id')
            ->get()
            ->filter(function ($place) use ($division) {
                return $division->amountDue($place) > 0;
            })
            ->values();
    }

    public function total(Division $division, $places)
    {
        return round($places->sum(function ($place) use ($division) {
            return $division->amountDue($place);
        }), 2);
    }

    /**
     * Get everything ready at Stripe for one payment.
     *
     * @param array $teamIds  the teams the manager wants to pay for
     * @param int   $shown    the total in pence that the manager saw, to notice a price that changed meanwhile
     * @return array ['payment' => DivisionPaymentDetail, 'clientSecret' => string] or ['problem' => string]
     *
     * @throws ApiErrorException
     */
    public function start(Division $division, User $user, array $teamIds, $shown)
    {
        $teamIds = $this->sorted($teamIds);

        // One at a time for each league, so two people can not pay for the same team at the same moment
        return Cache::lock('league-payment-'.$division->id, 60)->block(20, function () use ($division, $user, $teamIds, $shown) {
            $earlier = $this->settleEarlier($division, $user, $teamIds);

            $places = $this->unpaidPlaces($division)->whereIn('team_id', $teamIds)->values();
            $total = $this->total($division, $places);

            if ($earlier === 'busy') {
                return ['problem' => self::BUSY];
            }
            if (! count($teamIds) || $places->count() !== count($teamIds)) {
                return ['problem' => 'One of these teams does not need to be paid for any more. Please go back and check your choice.'];
            }
            if (Payments::pence($total) !== (int) $shown) {
                return ['problem' => 'The price of this league has changed. Please go back and check your order.'];
            }
            if ($earlier && Payments::pence($earlier['payment']->amount) === Payments::pence($total)) {
                return $earlier;
            }
            if ($earlier && ! $this->cancel($earlier['payment'])) {
                return ['problem' => self::BUSY];
            }

            $intent = $this->stripe()->paymentIntents->create([
                'amount' => Payments::pence($total),
                'currency' => Payments::currency(),
                // Everything switched on in the Stripe Dashboard (cards, Apple Pay, Google Pay, …) except the slow ones
                'excluded_payment_method_types' => Payments::SLOW,
                'description' => $division->name.' - '.$places->count().' '.($places->count() === 1 ? 'team' : 'teams'),
                'metadata' => [
                    'league' => $division->id,
                    'teams' => implode(',', $teamIds),
                    'manager' => $user->consumer->id,
                ],
            ]);

            $payment = DB::transaction(function () use ($division, $user, $teamIds, $total, $intent) {
                $owner = ['division_id' => $division->id, 'manager_id' => $user->consumer->id, 'amount' => $total, 'token' => $intent->id];
                DivisionPaymentSelectedTeam::create($owner + ['teams' => implode(',', $teamIds)]);

                return DivisionPaymentDetail::create($owner + ['status' => DivisionPaymentDetail::PENDING]);
            });

            return ['payment' => $payment, 'clientSecret' => $intent->client_secret];
        });
    }

    /**
     * Ask Stripe how a payment went, and hand out the places if the money is in.
     *
     * @return string 'paid', 'busy' or 'failed'
     *
     * @throws ApiErrorException
     */
    public function check(DivisionPaymentDetail $payment)
    {
        if ($payment->status === DivisionPaymentDetail::SUCCESS) {
            return 'paid';
        }

        $intent = $this->ask($payment);

        if ($intent && $this->complete($payment, $intent)) {
            return 'paid';
        }

        return $intent && in_array($intent->status, [PaymentIntent::STATUS_PROCESSING, PaymentIntent::STATUS_SUCCEEDED]) ? 'busy' : 'failed';
    }

    /**
     * Mark the teams as paid. Safe to call more than once: the return page and Stripe's own message both do.
     */
    public function complete(DivisionPaymentDetail $payment, PaymentIntent $intent)
    {
        if (! $this->isPaidInFull($payment, $intent)) {
            return false;
        }

        $first = DB::transaction(function () use ($payment) {
            $row = DivisionPaymentDetail::lockForUpdate()->find($payment->id);
            if ($row->status === DivisionPaymentDetail::SUCCESS) {
                return false;
            }

            $row->update(['status' => DivisionPaymentDetail::SUCCESS]);
            $teamIds = $this->teamIds($payment);
            $given = DivisionTeam::where('division_id', $payment->division_id)
                ->whereIn('team_id', $teamIds)
                ->whereNull('payment_id')
                ->update(['payment_id' => $payment->id]);

            if ($given !== count($teamIds)) {
                Log::warning("Payment {$payment->id} was for ".count($teamIds)." teams, but only $given still had to be paid for. Check if a refund is needed.");
            }

            return true;
        });

        $payment->refresh();

        if ($first) {
            // The money is in, so a mail server that is down must not turn this into an error
            rescue(function () use ($payment) {
                $this->sendReceipts($payment);
            });
        }

        return true;
    }

    public function isPaidInFull(DivisionPaymentDetail $payment, PaymentIntent $intent)
    {
        return $intent->id === $payment->token
            && $intent->status === PaymentIntent::STATUS_SUCCEEDED
            && $intent->currency === Payments::currency()
            && $intent->amount_received === Payments::pence($payment->amount);
    }

    public function teamIds(DivisionPaymentDetail $payment)
    {
        $choice = DivisionPaymentSelectedTeam::where('token', $payment->token)->where('division_id', $payment->division_id)->first();

        return $choice ? $this->sorted(explode(',', $choice->teams)) : [];
    }

    /**
     * What was bought, for the receipt: name, price for one team, number of teams.
     */
    public function receiptLines(DivisionPaymentDetail $payment)
    {
        $division = Division::with('package', 'prizePack')->find($payment->division_id);
        $places = DivisionTeam::where('payment_id', $payment->id)->get();
        $packages = $places->where('is_free', 0)->count();
        $lines = [];

        if ($packages && $division->package->price > 0) {
            $lines[] = [$division->package->name.' package', $division->package->price, $packages];
        }
        if ($places->count() && $division->prizePack && $division->prizePack->price > 0) {
            $lines[] = [$division->prizePack->name.' prize pack', $division->prizePack->price, $places->count()];
        }

        return $lines;
    }

    /**
     * Look at payments for the same teams that were started but never finished.
     *
     * @return array|string|null the payment to carry on with, 'busy' if one may still go through, or null
     */
    protected function settleEarlier(Division $division, User $user, array $teamIds)
    {
        $again = null;

        foreach (DivisionPaymentDetail::where('division_id', $division->id)->where('status', DivisionPaymentDetail::PENDING)->get() as $payment) {
            $its = $this->teamIds($payment);
            if (! array_intersect($its, $teamIds)) {
                continue;
            }

            $intent = $this->ask($payment);

            if ($intent && $this->complete($payment, $intent)) {
                continue;
            }
            if (! $intent || $intent->status === PaymentIntent::STATUS_CANCELED) {
                $payment->update(['status' => DivisionPaymentDetail::CANCELLED]);
                continue;
            }
            if (in_array($intent->status, [PaymentIntent::STATUS_PROCESSING, PaymentIntent::STATUS_REQUIRES_CAPTURE, PaymentIntent::STATUS_SUCCEEDED])) {
                return 'busy';
            }
            if (! $again && $its === $teamIds && $payment->manager_id === $user->consumer->id && $intent->amount === Payments::pence($payment->amount)) {
                $again = ['payment' => $payment, 'clientSecret' => $intent->client_secret];
                continue;
            }

            if (! $this->cancel($payment)) {
                return 'busy';
            }
        }

        return $again;
    }

    /**
     * The payment at Stripe, or null if Stripe does not know it: a test payment after switching to live keys, for example.
     */
    protected function ask(DivisionPaymentDetail $payment)
    {
        try {
            return $this->stripe()->paymentIntents->retrieve($payment->token);
        } catch (InvalidRequestException $e) {
            if ($e->getHttpStatus() === 404) {
                return null;
            }

            throw $e;
        }
    }

    /**
     * Close a payment that was started, so nobody can finish it any more. False if it was finished in the last moment.
     */
    protected function cancel(DivisionPaymentDetail $payment)
    {
        try {
            $this->stripe()->paymentIntents->cancel($payment->token);
        } catch (InvalidRequestException $e) {
            return false;
        }

        return $payment->update(['status' => DivisionPaymentDetail::CANCELLED]);
    }

    protected function sendReceipts(DivisionPaymentDetail $payment)
    {
        $division = Division::find($payment->division_id);
        $payer = Consumer::find($payment->manager_id)->user;

        event(new LeagueTeamsPaymentEvent([
            'user' => $payer,
            'toUser' => $payer,
            'division' => $division,
            'divisionPaymentDetail' => $payment,
            'lines' => $this->receiptLines($payment),
        ]));

        DivisionTeam::with('team.consumer.user')->where('payment_id', $payment->id)->get()
            ->filter(function ($place) use ($payment) {
                return $place->team->manager_id !== $payment->manager_id;
            })
            ->each(function ($place) use ($payer) {
                Mail::to($place->team->consumer->user->email)->send(new LeaguePaymentByOtherMail($place->team, $payer));
            });
    }

    protected function sorted(array $teamIds)
    {
        $teamIds = array_values(array_unique(array_filter(array_map('intval', $teamIds))));
        sort($teamIds);

        return $teamIds;
    }

    protected function stripe()
    {
        return app(StripeClient::class);
    }
}
