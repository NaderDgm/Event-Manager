<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        if (!Schema::hasTable('evenements')) {
            Schema::create('evenements', function (Blueprint $table) {
                $table->id();
                $table->string('titre');
                $table->text('description');
                $table->dateTime('date_debut');
                $table->dateTime('date_fin');
                $table->string('lieu');
                $table->integer('capacite_max');
                $table->integer('nombre_participants')->default(0);
                $table->enum('etat', ['ouvert', 'complet', 'annule'])->default('ouvert');
                $table->unsignedBigInteger('createur_id');
                $table->decimal('note_moyenne', 3, 2)->default(0);
                $table->timestamps();
                
                $table->foreign('createur_id')->references('id')->on('utilisateurs')->onDelete('cascade');
            });
        }
    }

    
    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};
