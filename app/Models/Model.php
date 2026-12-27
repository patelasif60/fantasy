<?php

namespace App\Models;

use App\Traits\SerializesDatesAsDatabaseFormat;
use Illuminate\Database\Eloquent\Model as EloquentModel;

abstract class Model extends EloquentModel
{
    use SerializesDatesAsDatabaseFormat;
}
