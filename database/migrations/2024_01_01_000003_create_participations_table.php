<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        if (!Schema::hasTable('participations')) {
            Schema::create('participations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('utilisateur_id');
                $table->unsignedBigInteger('evenement_id');
                $table->timestamp('date_inscription');
                $table->enum('statut', ['inscrit', 'annule'])->default('inscrit');
                $table->timestamps();
                
                $table->unique(['utilisateur_id', 'evenement_id']);
                $table->foreign('utilisateur_id')->references('id')->on('utilisateurs')->onDelete('cascade');
                $table->foreign('evenement_id')->references('id')->on('evenements')->onDelete('cascade');
            });
        }
    }

    
    public function down(): void
    {
        Schema::dropIfExists('participations');
    }
};
