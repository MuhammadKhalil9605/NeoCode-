<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'npm')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('npm', 20)->nullable()->unique()->after('name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'npm')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['npm']);
                $table->dropColumn('npm');
            });
        }
    }
};
