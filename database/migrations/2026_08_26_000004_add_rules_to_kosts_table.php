<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('kosts', 'rules')) {
            Schema::table('kosts', function (Blueprint $table) {
                $table->text('rules')->nullable()->after('description');
            });

            // If existing kost has description, copy it to rules as initial value if rules is empty
            DB::table('kosts')->whereNotNull('description')->update([
                'rules' => DB::raw('description')
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kosts', 'rules')) {
            Schema::table('kosts', function (Blueprint $table) {
                $table->dropColumn('rules');
            });
        }
    }
};
