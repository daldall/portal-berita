<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('profiles', 'profession')) {
            Schema::table('profiles', function (Blueprint $table) {
                $table->string('profession', 120)->default('Jurnalis Teknologi')->after('address');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('profiles', 'profession')) {
            Schema::table('profiles', function (Blueprint $table) {
                $table->dropColumn('profession');
            });
        }
    }
};
