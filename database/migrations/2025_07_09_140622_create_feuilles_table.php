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
        Schema::create('t_feuilles', function (Blueprint $table) {
            $table->bigIncrements('code_feuille');
            $table->foreignId('code_classeur')->constrained('t_classeurs', 'code_classeur');
            $table->string('nom_feuille');
            $table->string('libelle_feuille');
            $table->integer('nb_ligne_impr')->nullable();
            $table->text('icone')->nullable();
            $table->text('note')->nullable();
            $table->text('table_feuille');
            $table->text('structure_table')->nullable();
            $table->text('structure_view');
            $table->enum('source_donnees', ['Oui', 'Non'])->default('Non');
            $table->integer('statut')->nullable();
            $table->timestamp('date_insertion')->useCurrent();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_feuilles');
    }
};
