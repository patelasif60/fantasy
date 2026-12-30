<?php

namespace App\Models;


class DivisionPaymentDetail extends Model
{
    const PENDING = 'PENDING';
    const SUCCESS = 'SUCCESS';
    const CANCELLED = 'CANCELLED';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'manager_id', 'division_id', 'amount', 'status', 'token',
    ];
}
