<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RacketRental extends Model
{
    protected $fillable = [
        'reservation_id',
        'user_id',
        'racket_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'status',
        'status_pengembalian',
        'tanggal_sewa',
        'tanggal_kembali',
        'tanggal_dikembalikan',
        'durasi',
        'denda',
        'catatan',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function racket()
    {
        return $this->belongsTo(Racket::class);
    }
}