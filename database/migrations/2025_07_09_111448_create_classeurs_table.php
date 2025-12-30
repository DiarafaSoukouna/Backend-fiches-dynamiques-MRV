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
        Schema::create('t_classeurs', function (Blueprint $table) {
            $table->bigIncrements('code_classeur');
            $table->string('libelle_classeur');
            $table->text('note_classeur')->nullable();
            $table->string('couleur_classeur')->nullable();
            $table->unsignedBigInteger('id_projet')->nullable();
            $table->timestamp('date_insertion')->useCurrent();

        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_classeurs');
    }
};
