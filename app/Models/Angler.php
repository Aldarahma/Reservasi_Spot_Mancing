<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Angler extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
