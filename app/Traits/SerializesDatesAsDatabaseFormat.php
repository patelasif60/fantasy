<?php

namespace App\Traits;

use DateTimeInterface;

/**
 * Laravel 7+ serializes dates to JSON as ISO-8601. The web and mobile clients
 * expect the earlier "Y-m-d H:i:s" format, so keep producing that.
 */
trait SerializesDatesAsDatabaseFormat
{
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
