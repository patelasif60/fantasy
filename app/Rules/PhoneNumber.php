<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use RuntimeException;
use Twilio\Exceptions\TwilioException;
use Twilio\Rest\Client;

/**
 * Checks that a phone number exists using Twilio's lookup service.
 */
class PhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $connection = config('twilio.twilio.connections.twilio');

        if (empty($connection['sid']) || empty($connection['token'])) {
            throw new RuntimeException('Please provide a TWILIO_SID and TWILIO_TOKEN in your .env file.');
        }

        try {
            (new Client($connection['sid'], $connection['token']))->lookups->v1->phoneNumbers($value)->fetch();
        } catch (TwilioException $e) {
            $fail('Please enter valid phone number');
        }
    }
}
