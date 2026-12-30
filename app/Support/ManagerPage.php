<?php

namespace App\Support;

use App\Models\Fixture;
use App\Models\PredefinedCrest;
use Illuminate\Support\Facades\Auth;

/**
 * What the frame of a manager page needs to know: the title, the picture beside it and the kind of page.
 *
 * Kinds: app (title band, then the content), pitch (a pitch with a list beside it), setup (getting started,
 * with the league's dressing room), maker (the shirt designer) and door (sign up).
 */
class ManagerPage
{
    // route name (without "manage.") => [section, title, line under the title, picture, kind]
    const PAGES = [
        // my team
        'team.lineup' => ['team', null, '', '', 'pitch'],
        'teams.view.lineup' => ['team', null, '', '', 'pitch'],
        'team.lineup.more' => ['team', 'Player points', 'Points for each of your players, competition by competition.', 'own'],
        'teams.index' => ['team', 'Teams', 'The squads in your league.', 'pegs'],
        'teams.settings' => ['team', 'Your team', 'Change the line-up, name or shirt.', 'own'],
        'teams.settings.edit' => ['team', 'Team name and shirt', '', '', 'maker'],

        // league
        'division.info' => ['league', null, '', 'pegs'],
        'division.standings' => ['league', 'Rankings', 'How your league compares with every other league playing this season.', 'pegs'],
        'division.info.head.to.head' => ['league', 'Head to head', 'One team against one team, every week.', 'versus'],
        'division.info.fa.cup' => ['league', 'FA Cup', 'Points from real FA Cup matches, added up round by round.', 'cup'],
        'league.procupfixture' => ['league', 'Pro Cup', 'A straight knockout for every team in the league.', 'cup'],
        'league.champion.phases' => ['league', 'Champions League', 'Group games first, then the knockouts.', 'ears'],
        'league.europa.phases' => ['league', 'Europa League', 'A second European competition for the teams just behind.', 'vase'],
        'league.customcupfixture' => ['league', 'Custom cup', 'A cup your chairman set up.', 'shield'],
        'league.customcup' => ['league', 'Custom cup', 'A cup your chairman set up.', 'shield'],
        'division.rules.scoring' => ['league', 'Scoring rules', 'What each event is worth in your league.', 'board'],
        'division.rules.scoring.positions' => ['league', 'Scoring rules', '', 'board'],
        'division.rules.data' => ['league', 'Rules', '', 'board'],
        'division.halloffame' => ['league', 'Hall of fame', 'Everyone who has lifted the trophy so far.', 'cup'],
        'linked.league.*' => ['league', 'Linked leagues', 'Follow friends who play in another league.', 'pegs'],
        'linked.league.search' => ['league', 'Find a league', 'Follow friends who play in another league.', 'pegs'],
        'linked.league.search.results' => ['league', 'Find a league', '', 'pegs'],
        'linked.league.select.league' => ['league', 'Choose a league', '', 'pegs'],
        'linked.league.selected.leagues' => ['league', 'Check your choice', '', 'pegs'],
        'leaguereports*' => ['league', 'League reports', '', 'players'],
        'division.start' => ['league', null, '', 'pegs'],
        'division.approve.*' => ['league', 'New teams', '', 'pegs'],

        // chat
        'feed.index' => ['chat', 'Chat and news', 'Talk to the league and read the latest news.', 'talk'],
        'feed.post.details' => ['chat', 'News', 'News from Fantasy League.', 'talk'],
        'chat.*' => ['chat', 'Chat', 'Talk to the league.', 'talk'],

        // auction
        'auction.index' => ['auction', 'Auction', '', 'pads'],
        'auction.payment.index' => ['auction', 'Before the auction', 'What everyone needs to know before the bidding.', 'pads'],
        'auction.division.team' => ['auction', null, 'Enter the players this team bought.', '', 'pitch'],
        'auction.offline.index' => ['auction', 'Enter the squads', 'Choose a team and enter the players it bought.', 'pads'],
        'auction.online.sealed.bid.index' => ['auction', 'Sealed bid auction', 'Everyone bids in secret, round after round.', 'env'],
        'auction.online.sealed.bid.teams' => ['auction', null, 'Sealed bids for this round.', '', 'pitch'],
        'live.online.auction.start' => ['auction', 'Auction room', '', '', 'room'],
        'division.auction.settings' => ['settings', 'Auction settings', 'Date, budget and how bids are settled.', 'pads'],
        'division.auction.pdfdownloads' => ['auction', 'Auction pack', 'Print these for an auction around a table.', 'pack'],
        'division.auction.pendingpayment' => ['auction', 'Nearly auction time', 'Pay for the league and the auction can start.', 'pads'],
        'division.package.change' => ['auction', 'Change package', 'Pick what your league needs. You can change it until the auction.', 'pads'],
        'league.search.league' => ['', 'Choose a league', 'Pick the league you want to join.', ''],
        'division.team.approvals' => ['league', 'Join requests', 'Choose who can join your league.', 'pegs'],
        'division.payment.teams' => ['auction', 'Checkout', '', 'pegs'],
        'division.payment.checkout' => ['auction', 'Checkout', '', 'pegs'],
        'division.payment.result' => ['auction', 'Payment', '', 'pegs'],
        'division.payment.index' => ['auction', 'Payments', 'See who has paid before the season starts.', 'pegs'],

        // transfers
        'transfer.index' => ['transfers', 'Transfers', 'Everything you can do with your squad between auctions.', 'swap'],
        'transfer.free_agents' => ['transfers', 'Free agents', 'Players nobody in your league owns.', 'players'],
        'transfer.teams' => ['transfers', 'Transfer players', 'Choose the team first.', 'swap'],
        'transfer.transfer_players' => ['transfers', 'Transfer players', '', '', 'pitch'],
        'transfer.swap' => ['transfers', 'Swap deals', 'Two teams, two players, and cash if you need it to be fair.', 'swap'],
        'transfer.who_owns_who' => ['transfers', 'Who owns who', 'Every owned player and the team that has him.', 'players'],
        'transfer.sealed.bid.index' => ['transfers', 'Sealed bids', 'Choose a team to see or enter its bids.', 'env'],
        'transfer.sealed.bid.bids' => ['transfers', 'Pending bids', 'Bids are opened when the round closes.', 'env'],
        'transfer.sealed.bid.team' => ['transfers', 'Enter a sealed bid', '', '', 'pitch'],
        'teams.budget' => ['transfers', 'Budgets and quotas', 'Correct a team\'s money or transfer count.', 'pegs'],
        'division.transfer.history' => ['transfers', 'Transfer history', 'Every move made in your league this season.', 'swap'],

        // matches
        'matches.index' => ['matches', 'Matches', '', 'players'],
        'gameWeek.fixture.stats' => ['matches', 'Match details', '', 'players'],
        'pltable.stats' => ['matches', 'Premier League table', 'The real table, updated after every match.', 'players'],
        'more.players.index' => ['matches', 'Player list', 'Search the full list and download it for auction night.', 'players'],
        'stat.index' => ['matches', 'More stats', 'Look up any player or match week.', 'players'],

        // league settings
        'division.settings' => ['settings', 'League settings', '', 'sign'],
        'division.settings.edit' => ['settings', 'League settings', '', 'sign'],
        'division.custom.cups.index' => ['settings', 'Custom cups', 'Knockouts you set up yourself.', 'shield'],
        'division.custom.cups.create' => ['settings', 'New cup', '', 'shield'],
        'division.custom.cups.*' => ['settings', 'Custom cup', '', 'shield'],
        'division.history.index' => ['settings', 'Hall of fame', 'Past winners of your league.', 'cup'],
        'division.history.create' => ['settings', 'Add a past winner', '', 'cup'],
        'division.history.edit' => ['settings', 'Edit a past winner', '', 'cup'],

        // account and the rest
        'account.settings' => ['account', 'My account', 'Your details and how we contact you.', 'own'],
        'contactus' => ['account', 'Contact us', 'Send us a message and we will reply by email.', 'talk'],
        'more.division.index' => ['account', 'More', 'The rest of your league, in one place.', 'sign'],
        'more.index' => ['account', 'More', 'Your account, your leagues and the game guide.', 'sign'],

        // getting started
        'division.package.selection' => ['setup', 'Choose a package', '', '', 'setup'],
        'division.create' => ['setup', 'Name your league', '', '', 'setup'],
        'division.createnew' => ['setup', 'Create a league', '', '', 'setup'],
        'division.edit' => ['setup', 'Change the league name', '', '', 'setup'],
        'division.prizepack.selection' => ['setup', 'Choose a prize pack', '', '', 'setup'],
        'division.invite.managers' => ['setup', 'Invite your friends', '', '', 'setup'],
        'division.create.team' => ['setup', 'Create your team', '', '', 'maker'],
        'division.edit.team' => ['setup', 'Your name and shirt', '', '', 'maker'],
        'division.select.pitch' => ['setup', 'Choose your pitch', '', '', 'setup'],
        'division.app.info' => ['setup', 'You are ready to go', '', '', 'setup'],
        'division.join.already.social-league' => ['setup', 'You are already in', '', '', 'setup'],
        'division.join.*' => ['setup', 'Join a league', '', '', 'setup'],
        'division.enter.code' => ['setup', 'Enter your invitation code', '', '', 'setup'],
        'landing' => ['setup', 'Welcome to Fantasy League', '', '', 'setup'],
        'incomplete.profile.edit' => ['setup', 'Finish your profile', '', '', 'setup'],
        'register' => ['setup', 'Join Fantasy League', '', '', 'door'],
        'login' => ['setup', 'Welcome back', '', '', 'door'],
        'password.request' => ['setup', 'Forgotten your password?', '', '', 'door'],
        'password.reset' => ['setup', 'Choose a new password', '', '', 'door'],
        'verification.notice' => ['setup', 'Check your email', '', '', 'door'],
        'auth.users.admin.*' => ['setup', 'Set your password', '', '', 'door'],
    ];

    const SETTINGS = [
        'package' => 'Package',
        'prizepack' => 'Prize pack',
        'league' => 'League',
        'squad_and_formations' => 'Squad and formations',
        'points_setting' => 'Scoring system',
        'transfer' => 'Transfers and sealed bids',
        'european_cups' => 'European competitions',
    ];

    public $section;
    public $title;
    public $lead;
    public $art;
    public $kind;
    public $team;
    public $division;

    public static function current()
    {
        $page = new static;
        $route = request()->route();
        $division = $route ? $route->parameter('division') : null;
        $team = $route ? $route->parameter('team') : null;
        $name = preg_replace('/^manage(rs?)?\./', '', (string) optional($route)->getName());
        $found = static::PAGES[$name] ?? null;

        if (! $found) {
            foreach (static::PAGES as $pattern => $values) {
                if (strpos($pattern, '*') !== false && fnmatch($pattern, $name)) {
                    $found = $values;
                    break;
                }
            }
        }

        [$page->section, $page->title, $page->lead, $page->art, $page->kind] = array_pad($found ?? ['', '', '', '', 'app'], 5, 'app');

        $page->division = is_object($division) ? $division : static::firstLeague();
        $page->team = $page->ownTeam();

        $cup = $route ? $route->parameter('customCup') : null;
        if (is_object($cup)) {
            $page->title = $name === 'division.custom.cups.edit' ? 'Edit '.$cup->name : $cup->name;
        } elseif ($name === 'division.settings.edit') {
            $page->title = static::SETTINGS[$route->parameter('name')] ?? $page->title;
        } elseif ($name === 'division.payment.index' && ! Payments::areOn()) {
            [$page->title, $page->lead] = ['League teams', 'See who is in, and invite your friends.'];
        } elseif ($page->title === null) {
            $shown = $page->section === 'league' ? $page->division : (is_object($team) ? $team : null);
            $page->title = $shown ? $shown->name : ($page->section === 'league' ? 'Your league' : 'Your team');
        }

        return $page;
    }

    /**
     * Pages such as "My account" belong to no league: their menus open the manager's first league.
     */
    protected static function firstLeague()
    {
        $consumer = optional(Auth::user())->consumer;

        return $consumer ? $consumer->ownDivisionWithRegisterTeam()->first() : null;
    }

    protected function ownTeam()
    {
        $consumer = optional(Auth::user())->consumer;

        if (! $consumer) {
            return null;
        }

        return ($this->division ? $consumer->ownTeamDetails($this->division) : null) ?? $consumer->teams()->latest('teams.id')->first();
    }

    public function shirt()
    {
        return $this->team ? $this->team->shirtName() : 'claret-sleeves';
    }

    /**
     * The CSS variables that give the page the colours of the manager's team.
     */
    public function style()
    {
        return static::styleFor($this->shirt());
    }

    public static function styleFor($shirt)
    {
        $c = Shirt::colours($shirt);
        // on a strong colour the main button turns white
        [$cta, $text] = $c['on'] === '#ffffff' ? ['#ffffff', $c['deep']] : [$c['deep'], '#ffffff'];

        return "--p:{$c['p']};--s:{$c['s']};--deep:{$c['deep']};--field:{$c['field']};--on:{$c['on']};--cta:$cta;--ctat:$text";
    }

    /**
     * What the browser needs for the pictures: the manager's own team first, then the others in the league.
     */
    public function club()
    {
        return [
            'shirt' => $this->shirt(),
            'name' => $this->team ? $this->team->name : 'Your club',
            'number' => (string) ($this->team ? static::number($this->team) : 9),
            'badge' => $this->team ? $this->team->getBadgeUrl() : null,
            'league' => $this->division ? $this->division->name : null,
            'teams' => $this->teams(),
        ];
    }

    protected static function number($team)
    {
        return 2 + $team->id * 7 % 10;
    }

    protected function teams()
    {
        $teams = $this->division ? $this->division->divisionTeams()->with('consumer.user', 'media')->take(16)->get() : collect([$this->team])->filter();
        $badges = PredefinedCrest::with('media')->whereIn('id', $teams->pluck('crest_id')->filter())->get()->keyBy('id');

        return $teams->map(function ($team) use ($badges) {
            $picture = ($badges[$team->crest_id] ?? $team)->getMedia('crest')->last();

            return [
                'me' => $this->team && $team->id === $this->team->id,
                'name' => $team->name,
                'manager' => optional(optional($team->consumer)->user)->first_name ?? $team->name,
                'shirt' => $team->shirtName(),
                'number' => (string) static::number($team),
                'badge' => $picture ? $picture->getUrl('thumb') : null,
            ];
        })->sortByDesc('me')->values()->all();
    }

    /**
     * The leagues this user can switch to.
     */
    public function leagues()
    {
        $user = Auth::user();

        return $user->consumer->ownDivisionWithRegisterTeam()->map(function ($league) use ($user) {
            $team = $user->consumer->ownTeamDetails($league);

            return [
                'name' => $league->name,
                'url' => route('manage.division.start', ['division' => $league, 'role' => $user->can('ownLeaguesNav', $league) ? 'chairman' : 'manager']),
                'active' => $this->division && $league->id === $this->division->id,
                'shirt' => Shirt::url($team ? $team->shirtName() : Shirt::defaultFor($league->id)),
            ];
        });
    }

    public function nextMatch()
    {
        $fixture = Fixture::where('date_time', '>', now())->where('status', 'Fixture')->orderBy('date_time')->first();

        return $fixture ? get_date_time_in_carbon($fixture->date_time) : null;
    }
}
