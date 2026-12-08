<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    public $timestamps = false;

    // une reservation a 1 hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    // une reservation a plusieurs chambres (table chambre_reservation)
    public function chambres()
    {
        return $this->belongsToMany(Chambre::class);
    }
}
