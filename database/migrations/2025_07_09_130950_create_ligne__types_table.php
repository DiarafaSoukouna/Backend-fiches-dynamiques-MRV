<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('t_feuille_ligne_types', function (Blueprint $table) {
            $table->bigIncrements('code_feuille_ligne_type');
            $table->string('valeur_feuille_ligne_type');
            $table->string('structure_feuille_ligne_type')->nullable();
            $table->timestamp('date_insertion')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_feuille_ligne_types');
    }
};
