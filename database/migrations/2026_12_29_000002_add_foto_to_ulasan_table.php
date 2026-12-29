<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ulasan') && !Schema::hasColumn('ulasan', 'foto')) {
            Schema::table('ulasan', function (Blueprint $table) {
                $table->string('foto')->nullable()->after('komentar');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ulasan') && Schema::hasColumn('ulasan', 'foto')) {
            Schema::table('ulasan', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }
    }
};
