<?php

namespace App\Models;


class CustomCupFixture extends Model
{
    protected $guarded = ['id'];

    public function gameweek()
    {
        return $this->belongsTo(GameWeek::class);
    }
}
