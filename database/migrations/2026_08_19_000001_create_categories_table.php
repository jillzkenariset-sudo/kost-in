<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        // Add is_active to users if not exists
        if (!Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('role');
            });
        }

        // Add category_id and description to kosts
        if (!Schema::hasColumn('kosts', 'category_id')) {
            Schema::table('kosts', function (Blueprint $table) {
                $table->foreignId('category_id')->nullable()->after('type')->constrained()->nullOnDelete();
                $table->text('description')->nullable()->after('facilities');
            });
        }
    }

    public function down(): void {
        Schema::table('kosts', function (Blueprint $table) {
            if (Schema::hasColumn('kosts', 'category_id')) {
                $table->dropForeign(['category_id']);
                $table->dropColumn(['category_id', 'description']);
            }
        });

        if (Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }

        Schema::dropIfExists('categories');
    }
};
