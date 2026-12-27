<?php

namespace App\Models;


class DivisionPaymentSelectedTeam extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'manager_id',   'division_id',  'amount', 'token', 'teams',
    ];
}
