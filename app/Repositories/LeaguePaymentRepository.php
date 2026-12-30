<?php

namespace App\Repositories;

use App\Enums\Division\PaymentStatusEnum;
use App\Enums\Division\PaymentStatusValEnum;
use App\Models\DivisionTeam;
use App\Models\Season;
use App\Support\Payments;

class LeaguePaymentRepository
{
    public function getUnpaidLeagueTeams($division_id, $consumer = '', $others = false)
    {
        $divisionTeams = DivisionTeam::where('division_id', $division_id)->where('season_id', Season::getLatestSeason())
        ->with(['team', 'division.package'])->notPaid()
        // Without card payments nobody owes anything
        ->when(! Payments::areOn(), function ($query) {
            $query->whereRaw('1 = 0');
        });
        $divisionTeams->whereHas('division.package', function ($query) {
            $query->where('price', '<>', 0);
        });
        $divisionTeams->whereHas('team', function ($query) use ($consumer, $others) {
            if ($consumer) {
                if ($others) {
                    $query->where('manager_id', '<>', $consumer->id);
                } else {
                    $query->where('manager_id', $consumer->id);
                }
            }
        });

        return $divisionTeams;
    }

    public function getLeaguePaymentStatus($division, $consumer)
    {
        $ownUnpaidTeams = $this->getUnpaidLeagueTeams($division->id, $consumer);
        $otherUnpaidTeams = $this->getUnpaidLeagueTeams($division->id, $consumer, $others = true);

        if ($ownUnpaidTeams->count() == 0 && $otherUnpaidTeams->count() == 0) {
            return PaymentStatusValEnum::PAID;
        } else {
            return ($otherUnpaidTeams->count() > 0 && $ownUnpaidTeams->count() == 0) ? PaymentStatusValEnum::OTHER : PaymentStatusValEnum::PENDING;
        }
    }

    public function getLeaguePaymentMessage($division, $consumer)
    {
        $paymentStatus = $this->getLeaguePaymentStatus($division, $consumer);
        $message = PaymentStatusEnum::getValue($paymentStatus);
        if ($consumer->ownLeagues($division)) {
            return ($paymentStatus != PaymentStatusValEnum::PAID) ? PaymentStatusEnum::STATUS_CHAIRMAN : PaymentStatusEnum::PAID;
        } else {
            return PaymentStatusEnum::getValue($paymentStatus);
        }
    }

    public function getUnpaidLeagues()
    {
        return DivisionTeam::with(['team.consumer.user', 'division.consumer.user'])->where('season_id', Season::getLatestSeason())
        ->whereHas('team', function ($query) {
            $query->approve();
        })
        ->notPaid()->get()
        ->filter(function ($place) {
            return $place->division && $place->division->amountDue($place) > 0;
        });
    }

    public function getTeamsSortByUser($user, $division)
    {
        $consumer_id = $user->consumer->id;

        $otherTeams = DivisionTeam::with(['team', 'team.consumer.user', 'division'])
        ->whereHas('team', function ($query) {
            $query->approve();
        })
        ->where('season_id', Season::getLatestSeason())
        ->where('division_id', $division->id)
        ->whereHas('team', function ($query) use ($consumer_id) {
            return $query->where('manager_id', '<>', $consumer_id);
        });

        return DivisionTeam::with(['team', 'team.consumer.user', 'division'])
        ->whereHas('team', function ($query) {
            $query->approve();
        })
        ->where('season_id', Season::getLatestSeason())
        ->where('division_id', $division->id)
        ->whereHas('team', function ($query) use ($consumer_id) {
            return $query->where('manager_id', $consumer_id);
        })
        ->union($otherTeams)
        ->get();
    }
}
