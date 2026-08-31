<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 16)->nullable()->after('phone');
            $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable()->after('nik');
            $table->string('birth_place')->nullable()->after('gender');
            $table->date('birth_date')->nullable()->after('birth_place');
            $table->string('occupation')->nullable()->after('birth_date');
            $table->text('address')->nullable()->after('occupation');
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nik', 'gender', 'birth_place', 'birth_date', 'occupation', 'address']);
        });
    }
};
