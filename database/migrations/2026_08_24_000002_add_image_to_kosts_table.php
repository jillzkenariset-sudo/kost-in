<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasColumn('kosts', 'image')) {
            Schema::table('kosts', function (Blueprint $table) {
                $table->string('image')->nullable()->after('is_available');
            });
        }
    }

    public function down(): void {
        if (Schema::hasColumn('kosts', 'image')) {
            Schema::table('kosts', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};
