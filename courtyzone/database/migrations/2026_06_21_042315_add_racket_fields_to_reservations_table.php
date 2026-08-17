<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->foreignId('racket_id')
                  ->nullable()
                  ->constrained('rackets')
                  ->nullOnDelete();

            $table->unsignedInteger('racket_quantity')
                  ->nullable()
                  ->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['racket_id']);
            $table->dropColumn(['racket_id', 'racket_quantity']);
        });
    }
};