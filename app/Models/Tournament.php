<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    protected $guarded = [];

    public function spot()
    {
        return $this->belongsTo(Spot::class);
    }

    public function tickets()
    {
        return $this->hasMany(TournamentTicket::class);
    }
}
