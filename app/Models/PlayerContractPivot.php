<?php

namespace App\Models;

use App\Traits\SerializesDatesAsDatabaseFormat;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PlayerContractPivot extends Pivot
{
    use SerializesDatesAsDatabaseFormat;
}
