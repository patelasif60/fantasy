<?php

namespace App\Support;

use App\Enums\PlayerContractPositionEnum as Position;

/**
 * Turns what Sportmonks says about a match or player into the words this site uses.
 */
class SportmonksMatch
{
    // Player statistics we ask for: our name => Sportmonks type ids (added together)
    const STATS = [
        'appearance' => [119],
        'goal' => [52],
        'own_goal' => [324],
        'assist' => [79],
        'goal_conceded' => [88],
        'goalkeeper_save' => [57],
        'penalty_save' => [113],
        'penalty_missed' => [112],
        'yellow_card' => [84],
        'red_card' => [83, 85], // straight red, second yellow
    ];

    const DETAILED = [
        'GOALKEEPER' => Position::GOALKEEPER,
        'CENTRE_BACK' => Position::CENTREBACK,
        'LEFT_BACK' => Position::FULLBACK,
        'RIGHT_BACK' => Position::FULLBACK,
        'DEFENSIVE_MIDFIELD' => Position::DEFENSIVE_MIDFIELDER,
    ];

    const GENERAL = [
        24 => Position::GOALKEEPER,
        25 => Position::CENTREBACK,
        26 => Position::MIDFIELDER,
        27 => Position::STRIKER,
    ];

    const STATES = [
        'FT' => 'Played', 'AET' => 'Played', 'FT_PEN' => 'Played',
        'INPLAY_1ST_HALF' => 'Playing', 'HT' => 'Playing', 'INPLAY_2ND_HALF' => 'Playing', 'BREAK' => 'Playing',
        'POSTPONED' => 'Postponed', 'CANCELLED' => 'Cancelled',
        'SUSPENDED' => 'Suspended', 'INTERRUPTED' => 'Suspended', 'ABANDONED' => 'Suspended',
        'AWARDED' => 'Awarded', 'WO' => 'Awarded',
    ];

    public static function position(array $row)
    {
        return self::DETAILED[$row['detailedposition']['developer_name'] ?? ''] ?? self::GENERAL[$row['position_id'] ?? 0] ?? null;
    }

    /**
     * Status and score, as columns of the fixtures table.
     */
    public static function result(array $match, $homeClubId, $awayClubId)
    {
        $goals = [];
        foreach ($match['scores'] ?? [] as $score) {
            $goals[$score['description']][$score['score']['participant']] = $score['score']['goals'];
        }
        $status = self::STATES[$match['state']['developer_name'] ?? ''] ?? 'Fixture';
        $home = $goals['CURRENT']['home'] ?? null;
        $away = $goals['CURRENT']['away'] ?? null;
        $over = in_array($status, ['Played', 'Awarded']) && $home !== null && $away !== null;

        return [
            'status' => $status,
            'home_score' => $home,
            'away_score' => $away,
            'ht_home_score' => $goals['1ST_HALF']['home'] ?? null,
            'ht_away_score' => $goals['1ST_HALF']['away'] ?? null,
            'ft_home_score' => $over ? $home : null,
            'ft_away_score' => $over ? $away : null,
            'outcome' => $over ? ($home === $away ? 'D' : ($home > $away ? 'H' : 'A')) : null,
            'winner' => $over && $home !== $away ? ($home > $away ? $homeClubId : $awayClubId) : null,
        ];
    }
}
