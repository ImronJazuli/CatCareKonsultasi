<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pets') && ! Schema::hasColumn('pets', 'photo_path')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->string('photo_path', 255)->nullable()->after('medical_notes');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pets') && Schema::hasColumn('pets', 'photo_path')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->dropColumn('photo_path');
            });
        }
    }
};
