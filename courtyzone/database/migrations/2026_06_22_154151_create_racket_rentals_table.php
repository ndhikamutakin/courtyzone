<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRacketRentalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('racket_rentals', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
            ->constrained()
            ->onDelete('cascade');

        $table->foreignId('racket_id')
            ->constrained()
            ->onDelete('cascade');

        $table->integer('jumlah');

        $table->decimal('harga_satuan', 10, 2);

        $table->decimal('subtotal', 10, 2);

        $table->enum('status', [
            'pending',
            'dipinjam',
            'dibayar',
            'selesai'
        ])->default('pending');

        $table->enum('status_pengembalian', [
            'belum_kembali',
            'sudah_kembali'
        ])->default('belum_kembali');

        $table->date('tanggal_sewa');

        $table->date('tanggal_kembali')->nullable();

        $table->timestamp('tanggal_dikembalikan')
            ->nullable();

        $table->integer('durasi')->default(1);

        $table->decimal('denda', 10, 2)
            ->default(0);

        $table->text('catatan')
            ->nullable();

        $table->timestamps();
    });
}}