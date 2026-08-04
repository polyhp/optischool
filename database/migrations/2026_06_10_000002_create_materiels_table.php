<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materiels', function (Blueprint $table) {
            $table->id();
            $table->string('designation');
            $table->string('categorie')->nullable();
            $table->unsignedInteger('quantite')->default(0);
            $table->string('localisation')->nullable();
            $table->enum('etat', ['en_service', 'defectueux'])->default('en_service');
            $table->string('responsable')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiels');
    }
};
