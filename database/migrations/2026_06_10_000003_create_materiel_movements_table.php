<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materiel_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('materiel_id');
            $table->enum('type', ['entry', 'transfer', 'defective']);
            $table->unsignedInteger('quantite');
            $table->string('responsable');
            $table->string('destinataire')->nullable();
            $table->string('commentaire')->nullable();
            $table->timestamps();

            $table->foreign('materiel_id')->references('id')->on('materiels')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiel_movements');
    }
};
