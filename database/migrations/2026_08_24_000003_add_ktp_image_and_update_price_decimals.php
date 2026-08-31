<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Add ktp_image to users table if not present
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'ktp_image')) {
                $table->string('ktp_image')->nullable()->after('address');
            }
        });

        // 2. Widen decimal precisions to prevent out of range errors
        Schema::table('kosts', function (Blueprint $table) {
            $table->decimal('price', 15, 2)->change();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('total_price', 15, 2)->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->change();
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'ktp_image')) {
                $table->dropColumn('ktp_image');
            }
        });
    }
};
