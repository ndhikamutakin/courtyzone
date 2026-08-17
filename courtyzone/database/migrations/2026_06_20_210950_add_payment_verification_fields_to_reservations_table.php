<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentVerificationFieldsToReservationsTable extends Migration
{
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('payment_status')->default('menunggu_verifikasi')->after('status');
            $table->text('payment_note')->nullable()->after('payment_status');
            $table->timestamp('payment_verified_at')->nullable()->after('payment_note');
        });
    }

    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'payment_note', 'payment_verified_at']);
        });
    }
}