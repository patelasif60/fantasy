<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Reads football data from Sportmonks (https://docs.sportmonks.com/v3).
 */
class SportmonksClient
{
    const URL = 'https://api.sportmonks.com/v3/football/';

    /**
     * All rows of a list, from every page.
     */
    public function all($path, array $query = [])
    {
        $rows = [];
        $page = 1;

        do {
            $answer = $this->ask($path, $query + ['per_page' => 50, 'page' => $page]);
            $rows = array_merge($rows, $answer['data']);
            $more = $answer['pagination']['has_more'] ?? false;
        } while ($more && $page++ < 100);

        return $rows;
    }

    public function one($path, array $query = [])
    {
        return $this->ask($path, $query)['data'];
    }

    /**
     * Several short lists at once, five at a time. Keeps the keys of $paths.
     */
    public function many(array $paths, array $query = [])
    {
        $rows = [];

        foreach (array_chunk($paths, 5, true) as $some) {
            $answers = Http::pool(function ($pool) use ($some, $query) {
                foreach ($some as $key => $path) {
                    $pool->as((string) $key)->withHeaders(['Authorization' => $this->token()])->acceptJson()->timeout(30)->get(self::URL.$path, $query);
                }
            });
            foreach ($some as $key => $path) {
                $answer = $answers[$key];
                // One that failed is asked for again, on its own
                $rows[$key] = $answer instanceof Response && $answer->successful() && is_array($answer->json('data'))
                    ? $answer->json('data')
                    : $this->one($path, $query);
            }
        }

        return $rows;
    }

    protected function token()
    {
        $token = config('services.sportmonks.token');
        if (blank($token)) {
            throw new RuntimeException('SPORTMONKS_API_TOKEN is empty in .env.');
        }

        return $token;
    }

    protected function ask($path, array $query)
    {
        // The key goes in a header, never in the address, so it can not end up in a log
        $response = Http::withHeaders(['Authorization' => $this->token()])->acceptJson()->timeout(30)
            ->retry(3, 1000, null, false)->get(self::URL.$path, $query);

        if (! $response->successful() || ! is_array($response->json('data'))) {
            throw new RuntimeException("Sportmonks did not give $path (http {$response->status()}): ".$response->json('message'));
        }

        return $response->json();
    }
}
