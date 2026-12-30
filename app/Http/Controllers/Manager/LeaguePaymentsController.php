<?php

namespace App\Http\Controllers\Manager;

use App\Enums\YesNoEnum;
use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\DivisionPaymentDetail;
use App\Services\AuctionService;
use App\Services\DivisionService;
use App\Services\LeaguePaymentService;
use App\Services\StripePaymentService;
use App\Services\TeamService;
use App\Support\Payments;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Stripe\Exception\ApiErrorException;

class LeaguePaymentsController extends Controller
{
    /**
     * @var LeaguePaymentService
     */
    protected $leaguePaymentService;
    protected $teamService;
    protected $divisionService;
    protected $auctionService;
    protected $payments;

    public function __construct(LeaguePaymentService $leaguePaymentService, TeamService $teamService, AuctionService $auctionService, DivisionService $divisionService, StripePaymentService $payments)
    {
        $this->leaguePaymentService = $leaguePaymentService;
        $this->teamService = $teamService;
        $this->auctionService = $auctionService;
        $this->divisionService = $divisionService;
        $this->payments = $payments;
    }

    public function index(Request $request, Division $division, $type)
    {
        $teamApprovals = $this->divisionService->teamApprovals($division);
        $price = $division->getPrice();
        $allTeams = $this->leaguePaymentService->getTeamsSortByUser($request->user(), $division);
        $user = $request->user();

        if ($division->package->private_league == YesNoEnum::NO) {
            $team = $user->consumer->ownTeamDetails($division);

            // A social league is paid for straight away
            if ($team && $checkout = $this->leaguePaymentService->checkoutUrl($division, $team)) {
                return redirect($checkout);
            }

            if ($division->isInAuctionState()) {
                return redirect(route('manage.auction.payment.index', ['division' => $division, 'type'=>'auction']));
            } elseif (! $division->isPreAuctionState() && $team) {
                return redirect(route('manage.team.lineup', ['division' => $division, 'team' => $team]));
            }
        }

        return view('manager.divisions.payment.index', compact('division', 'price', 'allTeams', 'user', 'teamApprovals'));
    }

    public function auctionIndex(Request $request, Division $division, $type)
    {
        return view(
            'manager.divisions.preauction.auction',
            $this->auctionService->getPreAuctionDetails($division)
        );
    }

    /**
     * Step 1: choose which teams to pay for.
     */
    public function select(Request $request, Division $division)
    {
        $this->authorize('view', $division);

        $places = $this->payments->unpaidPlaces($division);
        if ($places->isEmpty()) {
            return $this->nothingToPay($division);
        }

        // Start with the team that was clicked, or else the manager's own
        $chosen = $places->firstWhere('team_id', (int) $request->query('teamId'))
            ?? $places->firstWhere('team.manager_id', $request->user()->consumer->id);

        return view('manager.divisions.payment.team_selection', compact('division', 'places', 'chosen'));
    }

    /**
     * Step 2: the order and the ways to pay.
     */
    public function checkout(Request $request, Division $division)
    {
        $this->authorize('view', $division);

        $teamIds = array_map('intval', (array) $request->query('teams'));
        $places = $this->payments->unpaidPlaces($division)->whereIn('team_id', $teamIds)->values();
        if ($places->isEmpty()) {
            return $this->nothingToPay($division);
        }

        $amount = $this->payments->total($division, $places);
        $via = $this->via($request);

        return view('manager.divisions.payment.checkout', compact('division', 'places', 'amount', 'via'));
    }

    /**
     * Step 3: the checkout asks for a payment at Stripe. The price is worked out again here.
     */
    public function payment(Request $request, Division $division)
    {
        $this->authorize('view', $division);

        try {
            $result = Payments::areOn()
                ? $this->payments->start($division, $request->user(), (array) $request->input('teams'), $request->input('total'))
                : ['problem' => 'Payments are not available right now. Nothing has been charged.'];
        } catch (ApiErrorException | LockTimeoutException $e) {
            report($e);

            return response()->json(['message' => 'Payments are not available right now. Nothing has been charged. Please try again later.'], 503);
        }

        if (isset($result['problem'])) {
            return response()->json(['message' => $result['problem']], 422);
        }

        return response()->json([
            'clientSecret' => $result['clientSecret'],
            'returnUrl' => route('manage.division.payment.result', ['division' => $division, 'payment' => $result['payment']] + array_filter(['via' => $this->via($request)])),
        ]);
    }

    /**
     * Step 4: Stripe sends the manager back here. What really happened is asked at Stripe, not read from the address.
     */
    public function result(Request $request, Division $division, DivisionPaymentDetail $payment)
    {
        abort_unless($payment->division_id === $division->id && $payment->manager_id === $request->user()->consumer->id, 404);

        try {
            $state = $this->payments->check($payment);
        } catch (ApiErrorException $e) {
            report($e);
            $state = 'busy';
        }

        $lines = $state === 'paid' ? $this->payments->receiptLines($payment) : [];
        $teamIds = $this->payments->teamIds($payment);
        $via = $this->via($request);

        return view('manager.divisions.payment.status', compact('division', 'payment', 'state', 'lines', 'teamIds', 'via'));
    }

    protected function nothingToPay(Division $division)
    {
        flash('There is nothing to pay for these teams.')->warning();

        return redirect(route('manage.division.payment.index', ['division' => $division, 'type' => 'league']));
    }

    protected function via(Request $request)
    {
        return $request->input('via') === 'social' ? 'social' : '';
    }
}
