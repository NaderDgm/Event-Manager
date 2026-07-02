<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table) {
            if (!Schema::hasColumn('utilisateurs', 'telephone')) {
                $table->string('telephone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('utilisateurs', 'actif')) {
                $table->boolean('actif')->default(true)->after('role');
            }
        });
    }

    
    public function down(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table) {
            if (Schema::hasColumn('utilisateurs', 'telephone')) {
                $table->dropColumn('telephone');
            }
            if (Schema::hasColumn('utilisateurs', 'actif')) {
                $table->dropColumn('actif');
            }
        });
    }
};
