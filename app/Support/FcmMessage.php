<?php

namespace App\Support;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;

/**
 * Sends push notifications through the Firebase Cloud Messaging HTTP v1 API.
 *
 * Google switched off the legacy server-key API that kawankoding/laravel-fcm used,
 * so this authenticates with a Firebase service account instead.
 */
class FcmMessage
{
    protected $tokens = [];

    protected $data = [];

    protected $notification = [];

    public function to($tokens)
    {
        $this->tokens = array_values(array_filter((array) $tokens));

        return $this;
    }

    public function data(array $data)
    {
        // The v1 API only accepts string values.
        $this->data = array_map('strval', $data);

        return $this;
    }

    public function notification(array $notification)
    {
        $this->notification = $notification;

        return $this;
    }

    /**
     * @return array Response for each device token
     */
    public function send()
    {
        $project = config('services.fcm.project_id');
        $credentials = config('services.fcm.credentials');

        if (! $project || ! $credentials) {
            info('Push notification skipped: FCM_PROJECT_ID and FCM_CREDENTIALS are not set.');

            return [];
        }

        $accessToken = (new ServiceAccountCredentials(
            'https://www.googleapis.com/auth/firebase.messaging',
            $credentials
        ))->fetchAuthToken()['access_token'];

        $responses = [];

        foreach ($this->tokens as $token) {
            $responses[] = Http::withToken($accessToken)
                ->post("https://fcm.googleapis.com/v1/projects/{$project}/messages:send", [
                    'message' => [
                        'token' => $token,
                        'data' => $this->data,
                        'notification' => $this->notification,
                    ],
                ])
                ->json();
        }

        return $responses;
    }
}
