<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lapangan',
        'jenis',
        'harga_per_jam',
        'status',
    ];

    /**
     * Scope untuk ambil court yang berstatus tersedia saja.
     * Dipakai di sisi user supaya court yang sedang maintenance
     * tidak muncul di daftar booking.
     */
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }

    /**
     * Relasi ke reservations.
     * Satu court bisa punya banyak reservasi.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}