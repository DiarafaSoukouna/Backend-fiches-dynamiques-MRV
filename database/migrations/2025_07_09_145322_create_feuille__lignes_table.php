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
        Schema::create('t_feuille_lignes', function (Blueprint $table) {
            $table->bigIncrements('code_feuille_ligne');
            $table->foreignId('code_feuille')->constrained('t_feuilles', 'code_feuille');
            $table->string('nom_ligne');
            $table->string('libelle_ligne');
            $table->string('type_ligne');
            $table->enum('requis', ['Oui', 'Non'])->default('Non');
            $table->enum('afficher', ['Oui', 'Non'])->default('Oui');
            $table->text('nom_colonne');
            $table->integer('rang');
            $table->string('options_ligne')->nullable();
            $table->enum('mobile', ['Oui', 'Non'])->default('Non');
            $table->integer('formulaire');
            $table->timestamp('date_insertion')->default(DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_feuille_lignes');
    }
};
