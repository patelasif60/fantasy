<?php

namespace App\Support;

use App\Enums\PlayerContractPositionEnum as Position;
use App\Models\Player;
use App\Models\PlayerContract;

/**
 * The number that managers use to find a player at an auction, such as 101 for a goalkeeper.
 * A player without a code is left out of the auction lists.
 */
class PlayerCodes
{
    // The same numbers as on the printed player lists: first and last code of each position
    const RANGES = [
        Position::GOALKEEPER => [101, 199],
        Position::FULLBACK => [201, 299],
        Position::CENTREBACK => [301, 399],
        Position::DEFENSIVE_MIDFIELDER => [401, 599],
        Position::MIDFIELDER => [401, 599],
        Position::STRIKER => [601, 899],
    ];

    // For a position that has used all its codes
    const SPARE = 901;

    /**
     * Give a code to every Premier League player who has none. Codes that are there already never change.
     */
    public static function giveMissing()
    {
        $taken = Player::whereNotNull('short_code')->pluck('short_code', 'short_code')->all();

        $contracts = PlayerContract::active()
            ->join('players', 'players.id', '=', 'player_contracts.player_id')
            ->join('clubs', 'clubs.id', '=', 'player_contracts.club_id')
            ->where('clubs.is_premier', true)
            ->whereNull('players.short_code')
            ->orderBy('clubs.name')->orderBy('players.last_name')->orderBy('players.first_name')->orderBy('players.id')
            ->get(['player_contracts.player_id', 'player_contracts.position'])
            ->unique('player_id');

        foreach ($contracts as $contract) {
            $code = static::next($contract->position, $taken);
            $taken[$code] = $code;
            Player::whereKey($contract->player_id)->update(['short_code' => $code]);
        }

        return $contracts->count();
    }

    /**
     * The first free code for a position. The keys of $taken are the codes in use.
     */
    public static function next($position, array $taken)
    {
        [$code, $last] = static::RANGES[$position] ?? [static::SPARE, PHP_INT_MAX];

        while (isset($taken[$code])) {
            $code = $code === $last ? static::SPARE : $code + 1;
        }

        return (string) $code;
    }
}
