<?php

namespace App\Services;

use App\Repositories\LeaguePaymentRepository;

class LeaguePaymentService
{
    /**
     * The LeaguePayment repository instance.
     *
     * @var LeaguePaymentRepository
     */
    protected $leaguePaymentRepository;

    /**
     * Create a new service instance.
     *
     * @param LeaguePaymentRepository $leaguePaymentRepository
     */
    public function __construct(LeaguePaymentRepository $leaguePaymentRepository)
    {
        $this->leaguePaymentRepository = $leaguePaymentRepository;
    }

    /**
     * The checkout for a team that has just joined a league, or null when it has nothing to pay.
     */
    public function checkoutUrl($division, $team)
    {
        if (! app(StripePaymentService::class)->unpaidPlaces($division)->contains('team_id', $team->id)) {
            return null;
        }

        return route('manage.division.payment.checkout', ['division' => $division, 'teams' => [$team->id], 'via' => 'social']);
    }

    public function getLeaguePaymentStatus($division, $consumer)
    {
        return $this->leaguePaymentRepository->getLeaguePaymentStatus($division, $consumer);
    }

    public function getUnpaidLeagues()
    {
        return $this->leaguePaymentRepository->getUnpaidLeagues();
    }

    public function getLeaguePaymentMessage($division, $consumer)
    {
        return $this->leaguePaymentRepository->getLeaguePaymentMessage($division, $consumer);
    }

    public function getTeamsSortByUser($data, $division)
    {
        return $this->leaguePaymentRepository->getTeamsSortByUser($data, $division);
    }
}
