<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        
        if (Schema::hasTable('utilisateurs') && !Schema::hasColumn('utilisateurs', 'nom')) {
            Schema::table('utilisateurs', function (Blueprint $table) {
                $table->string('nom')->nullable()->after('id');
                $table->string('prenom')->nullable()->after('nom');
                $table->string('telephone')->nullable()->after('email_verified_at');
                $table->enum('role', ['utilisateur', 'admin'])->default('utilisateur')->change();
                $table->boolean('actif')->default(true)->after('role');
            });
        }
    }

    
    public function down(): void
    {
        if (Schema::hasTable('utilisateurs')) {
            Schema::table('utilisateurs', function (Blueprint $table) {
                if (Schema::hasColumn('utilisateurs', 'nom')) {
                    $table->dropColumn(['nom', 'prenom', 'telephone', 'actif']);
                }
            });
        }
    }
};
