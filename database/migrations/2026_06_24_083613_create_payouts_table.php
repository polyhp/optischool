<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ecole_id');
            $table->integer('amount');
            $table->string('phone_number');
            $table->string('mode'); // moov, mtn, celtiis
            $table->string('status'); // pending, approved, failed
            $table->string('fedapay_payout_id')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->foreign('ecole_id')->references('id')->on('ecoles')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payouts');
    }
};
