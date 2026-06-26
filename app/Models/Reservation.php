<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $guarded = [];

    public function fishingSession()
    {
        return $this->belongsTo(FishingSession::class);
    }

    public function spot()
    {
        return $this->belongsTo(Spot::class);
    }

    public function angler()
    {
        return $this->belongsTo(Angler::class);
    }

    public function catchReport()
    {
        return $this->hasOne(CatchReport::class);
    }
}
