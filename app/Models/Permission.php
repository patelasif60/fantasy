<?php

namespace App\Models;

use App\Traits\SerializesDatesAsDatabaseFormat;
use Spatie\Permission\Models\Permission as BasePermission;

class Permission extends BasePermission
{
    use SerializesDatesAsDatabaseFormat;

}
