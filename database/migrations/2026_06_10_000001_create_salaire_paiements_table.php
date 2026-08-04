<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salaire_paiements', function (Blueprint $table) {
            $table->id();
            $table->integer('idemploye');
            $table->unsignedTinyInteger('mois');
            $table->unsignedSmallInteger('annee');
            $table->unsignedBigInteger('montant')->default(0);
            $table->enum('statut', ['paid', 'unpaid'])->default('unpaid');
            $table->string('responsable')->nullable();
            $table->timestamp('date_paiement')->nullable();
            $table->string('commentaire')->nullable();
            $table->timestamps();

            // Foreign key using unsignedInteger since employes.idemploye is int
            $table->foreign('idemploye')->references('idemploye')->on('employes')->onDelete('cascade');
            $table->unique(['idemploye', 'mois', 'annee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salaire_paiements');
    }
};
