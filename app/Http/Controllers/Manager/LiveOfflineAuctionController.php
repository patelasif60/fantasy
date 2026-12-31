<?php

namespace App\Http\Controllers\Manager;

use JavaScript;
use Validator;
use App\Models\Team;
use App\Models\Player;
use App\Models\Division;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\AuctionRules;
use App\Services\AuctionService;
use App\Services\PackageService;
use App\Http\Controllers\Controller;
use App\Enums\TeamPointsPositionEnum;
use App\Services\ValidateFormationService;
use App\Enums\PlayerContractPosition\AllPositionEnum;
use Illuminate\Support\Arr;

class LiveOfflineAuctionController extends Controller
{
    /**
     * @var service
     */
    protected $service;

    /**
     * @var validateFormationService
     */
    protected $validateFormationService;

    /**
     * @var packageService
     */
    protected $packageService;

    /**
     * @var AuctionRules
     */
    protected $rules;

    public function __construct(AuctionService $service, ValidateFormationService $validateFormationService, PackageService $packageService, AuctionRules $rules)
    {
        $this->rules = $rules;
        $this->service = $service;
        $this->validateFormationService = $validateFormationService;
        $this->packageService = $packageService;
    }

    public function index(Division $division)
    {
        $this->authorize('isChairmanOrManagerOrParentleague', [$division, auth()->user()->consumer->ownTeamDetails($division)]);

        $divisionTeams = $this->service->getDivisionTeamsDetails($division);
        $teamsSizeFlag = $this->service->allTeamSizeFull($division);

        JavaScript::put([
            'ownLeague' => auth()->user()->consumer->ownLeagues($division),
            'ownTeam' => auth()->user()->consumer->ownTeamDetails($division),
            'coChairmanOwnLeagues' => auth()->user()->consumer->isCoChairmanOfLeague($division),
        ]);

        $auctionPackPdfDownload = $this->service->auctionPackPdfDownload($division);

        return view('manager.live_offline_auction.index', compact('division', 'teamsSizeFlag', 'auctionPackPdfDownload'));
    }

    public function getTeams(Division $division)
    {
        $this->authorize('isChairmanOrManagerOrParentleague', [$division, auth()->user()->consumer->ownTeamDetails($division)]);
        
        $divisionTeams = $this->service->getDivisionTeamsDetails($division);

        return response()->json([
            'data' => $divisionTeams,
        ]);
    }

    public function getTeamDetails(Division $division, Team $team)
    {
        $this->authorize('isChairmanOrManagerAndOwnDivision', [$division, $team]);

        $clubs = $this->service->getClubs();
        $positions = $this->service->getPositions($division);
        $canEnterBids = auth()->user()->can('enterOfflineBids', $division);
        $state = $this->teamState($division, $team);

        JavaScript::put([
            'defaultSquadSize' => $division->getOptionValue('default_squad_size'),
            'team' => $team,
            'maxClubPlayers' => $division->getOptionValue('default_max_player_each_club'),
            'division' => $division,
            'canEnterBids' => $canEnterBids,
            'mergeDefenders' => $division->getOptionValue('merge_defenders'),
            'defensiveMidfields' => $division->getOptionValue('defensive_midfields'),
            'assetUrl' => asset('assets/frontend'),
            'playerPositions' => TeamPointsPositionEnum::asSelectArray(),
            'allPositionEnum' => ALLPositionEnum::asArray(),
            'bidIncrement' => $division->getOptionValue('pre_season_auction_bid_increment'),
        ] + Arr::except($state, 'pitch'));

        return view('manager.live_offline_auction.team', compact('division', 'team', 'clubs', 'positions', 'canEnterBids', 'state'));
    }

    /**
     * What changes on the page when the team changes.
     */
    protected function teamState(Division $division, Team $team)
    {
        $availablePostions = $this->validateFormationService->getEnabledPositions($division, $this->service->getTeamPlayerPostions($team));

        return [
            'teamBudget' => $team->team_budget,
            'totalTeamPlayers' => $team->teamPlayers->count(),
            'teamClubsPlayer' => $this->service->getTeamClubsPlayer($team),
            'availablePostions' => collect($availablePostions)->map(function ($position) {
                return player_position_short($position);
            })->values(),
            'pitch' => view('manager.live_offline_auction.partials.pitch', [
                'division' => $division,
                'team' => $team,
                'teamPlayers' => $this->service->getTeamPlayersPositionWise($division, $team),
                'canEnterBids' => auth()->user()->can('enterOfflineBids', $division),
            ])->render(),
        ];
    }

    public function getPlayers(Request $request, Division $division, Team $team)
    {
        $this->authorize('isChairmanOrManager', [$division, $team]);

        $players = $this->service->getPlayers($division, $team, $request->all());

        return response()->json([
            'data' => $players,
        ]);
    }

    public function create(Request $request, Division $division, Team $team)
    {
        $this->authorize('isChairmanOrManagerAndOwnDivision', [$division, $team]);

        $error = $this->oneAtATime($division, $team, function () use ($request, $division, $team) {
            return $this->invalid($request, ['amount', 'player_id', 'club_id'])
                ?? $this->rules->entryError($division)
                ?? $this->rules->purchaseError($division, $team, $request->all())
                ?? ($this->service->create($division, $team, $request->all()) ? null : __('messages.data.saved.error'));
        });

        return $this->answer($request, $division, $team, $request->get('player_id'), $error, __('messages.data.saved.success'));
    }

    public function edit(Request $request, Division $division, Team $team)
    {
        $this->authorize('isChairmanOrManagerAndOwnDivision', [$division, $team]);

        $error = $this->oneAtATime($division, $team, function () use ($request, $division, $team) {
            return $this->invalid($request, ['amount', 'player_id'])
                ?? $this->rules->entryError($division)
                ?? $this->rules->changeError($division, $team, $request->all())
                ?? ($this->service->edit($division, $team, $request->all()) ? null : __('messages.data.saved.error'));
        });

        return $this->answer($request, $division, $team, $request->get('player_id'), $error, __('messages.data.saved.success'));
    }

    public function destroy(Request $request, Division $division, Team $team, Player $player)
    {
        $this->authorize('isChairmanOrManagerAndOwnDivision', [$division, $team]);

        $error = $this->oneAtATime($division, $team, function () use ($division, $team, $player) {
            return $this->rules->entryError($division)
                ?? $this->rules->closedError($division)
                ?? ($this->service->destroy($division, $team, $player) ? null : __('messages.data.deleted.error'));
        });

        return $this->answer($request, $division, $team, $player->id, $error, __('messages.data.deleted.success'));
    }

    protected function invalid(Request $request, array $numbers)
    {
        $validator = Validator::make($request->all(), array_fill_keys($numbers, 'required|numeric'));

        return $validator->fails() ? $validator->errors()->first() : null;
    }

    /**
     * Two quick bids must not use the same money or the same player, so a league makes one change at a time.
     */
    protected function oneAtATime(Division $division, Team $team, callable $change)
    {
        return DB::transaction(function () use ($division, $team, $change) {
            Division::whereKey($division->id)->lockForUpdate()->first();
            $team->refresh();

            return $change();
        });
    }

    /**
     * The page asks in the background and gets the team as it is now. A normal form post goes back to the page.
     */
    protected function answer(Request $request, Division $division, Team $team, $playerId, $error, $success)
    {
        if (! $request->expectsJson()) {
            $error ? flash($error)->error() : flash($success)->success();

            return redirect()->back();
        }

        $team = $team->fresh();
        $bid = $error ? null : $this->service->getAuctionBid($team, $playerId);

        return response()->json([
            'message' => $error ?? $success,
            'team' => $this->teamState($division, $team),
            'player' => [
                'id' => (int) $playerId,
                'bid' => $bid ? $bid->transfer_value : null,
                'team_id' => $bid ? $team->id : null,
                'team_name' => $bid ? $team->name : null,
            ],
        ], $error ? 422 : 200);
    }

    public function close(Division $division)
    {
        $this->authorize('liveOfflineAuctionChairman', $division);

        if ($this->service->allTeamSizeFull($division)) {

            if ($this->service->close($division)) {

                flash(__('messages.data.saved.success'))->success();

                return redirect()->route('manage.division.info', ['division' => $division]);
            }
        }

        flash(__('messages.data.saved.error'))->error();

        return redirect()->back();
    }
}
