<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentProofToReservationsTable extends Migration
{
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {

            $table->string('payment_proof')
                  ->nullable()
                  ->after('total_harga');

        });
    }

    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {

            $table->dropColumn('payment_proof');

        });
    }
}
