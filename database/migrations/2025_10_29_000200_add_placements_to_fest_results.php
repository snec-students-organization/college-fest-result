<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('fest_results', function (Blueprint $table) {
            if (!Schema::hasColumn('fest_results', 'first_place')) {
                $table->string('first_place')->nullable()->after('team_b_points');
            }
            if (!Schema::hasColumn('fest_results', 'second_place')) {
                $table->string('second_place')->nullable()->after('first_place');
            }
            if (!Schema::hasColumn('fest_results', 'third_place')) {
                $table->string('third_place')->nullable()->after('second_place');
            }
        });
    }

    public function down(): void
    {
        Schema::table('fest_results', function (Blueprint $table) {
            if (Schema::hasColumn('fest_results', 'third_place')) {
                $table->dropColumn('third_place');
            }
            if (Schema::hasColumn('fest_results', 'second_place')) {
                $table->dropColumn('second_place');
            }
            if (Schema::hasColumn('fest_results', 'first_place')) {
                $table->dropColumn('first_place');
            }
        });
    }
};


