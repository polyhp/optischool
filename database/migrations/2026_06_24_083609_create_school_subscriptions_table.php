<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ecole_id');
            $table->string('plan');
            $table->integer('amount');
            $table->integer('duration_years');
            $table->string('transaction_id')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('ends_at');
            $table->timestamps();

            $table->foreign('ecole_id')->references('id')->on('ecoles')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_subscriptions');
    }
};
