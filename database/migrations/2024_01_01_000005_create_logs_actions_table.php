<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        if (!Schema::hasTable('logs_actions')) {
            Schema::create('logs_actions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('utilisateur_id')->nullable();
                $table->string('action');
                $table->string('table_affectee');
                $table->integer('id_enregistrement');
                $table->text('details')->nullable();
                $table->timestamp('date_action');
                $table->timestamps();
                
                $table->foreign('utilisateur_id')->references('id')->on('utilisateurs')->onDelete('set null');
            });
        }
    }

    
    public function down(): void
    {
        Schema::dropIfExists('logs_actions');
    }
};
