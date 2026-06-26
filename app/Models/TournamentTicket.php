<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TournamentTicket extends Model
{
    protected $guarded = [];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function angler()
    {
        return $this->belongsTo(Angler::class);
    }
}
