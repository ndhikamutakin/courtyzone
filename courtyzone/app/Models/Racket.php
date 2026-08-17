<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Racket extends Model
{
    use HasFactory;

    protected $table = 'rackets';

    protected $fillable = [
        'name',
        'stock',
        'price',
    ];

    public function rentals()
{
    return $this->hasMany(RacketRental::class);
}}