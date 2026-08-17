<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'court_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'status',
        'total_harga',
        'payment_proof',
        'racket_id',
        'racket_quantity',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function court()
    {
        return $this->belongsTo(Court::class);
    }

    public function racket()
{
    return $this->belongsTo(Racket::class);
}

    public function racketRentals()
    {
        return $this->hasMany(RacketRental::class);
    }
}