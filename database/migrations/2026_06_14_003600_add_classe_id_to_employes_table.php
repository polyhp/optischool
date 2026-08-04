<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            $table->integer('IdClasse')->nullable()->after('idtypesemploye');
            $table->foreign('IdClasse')->references('IdClasse')->on('classes')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            $table->dropForeign(['IdClasse']);
            $table->dropColumn('IdClasse');
        });
    }
};
