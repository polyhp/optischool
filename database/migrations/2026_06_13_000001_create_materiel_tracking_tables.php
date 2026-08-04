<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materiel_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ecole_id')->index();
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->string('libelle', 100);
            $table->string('code', 20);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['ecole_id', 'parent_id', 'code']);
            $table->foreign('parent_id')->references('id')->on('materiel_categories')->nullOnDelete();
        });

        Schema::create('materiel_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ecole_id')->index();
            $table->unsignedBigInteger('subcategory_id')->index();
            $table->string('code', 60);
            $table->unsignedInteger('numero');
            $table->string('designation')->nullable();
            $table->date('date_acquisition')->nullable();
            $table->unsignedInteger('duree_vie_mois')->nullable();
            $table->date('date_fin_vie')->nullable();
            $table->enum('etat', ['disponible', 'affecte', 'en_maintenance', 'defectueux', 'reforme'])->default('disponible');
            $table->unsignedBigInteger('employe_id')->nullable()->index();
            $table->string('localisation')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['ecole_id', 'code']);
            $table->foreign('subcategory_id')->references('id')->on('materiel_categories')->cascadeOnDelete();
        });

        Schema::create('materiel_item_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id')->index();
            $table->string('type', 50);
            $table->unsignedBigInteger('employe_id')->nullable();
            $table->string('responsable');
            $table->text('commentaire')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('item_id')->references('id')->on('materiel_items')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiel_item_events');
        Schema::dropIfExists('materiel_items');
        Schema::dropIfExists('materiel_categories');
    }
};
