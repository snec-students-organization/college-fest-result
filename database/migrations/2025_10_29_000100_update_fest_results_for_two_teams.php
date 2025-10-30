<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('fest_results', function (Blueprint $table) {
            if (Schema::hasColumn('fest_results', 'participant_name')) {
                $table->dropColumn(['participant_name']);
            }
            if (Schema::hasColumn('fest_results', 'college_name')) {
                $table->dropColumn(['college_name']);
            }
            if (Schema::hasColumn('fest_results', 'position')) {
                $table->dropColumn(['position']);
            }
            if (Schema::hasColumn('fest_results', 'points')) {
                $table->dropColumn(['points']);
            }
        });

        Schema::table('fest_results', function (Blueprint $table) {
            if (!Schema::hasColumn('fest_results', 'team_a_points')) {
                $table->unsignedInteger('team_a_points')->default(0)->after('event_name');
            }
            if (!Schema::hasColumn('fest_results', 'team_b_points')) {
                $table->unsignedInteger('team_b_points')->default(0)->after('team_a_points');
            }
        });
    }

    public function down(): void
    {
        Schema::table('fest_results', function (Blueprint $table) {
            if (Schema::hasColumn('fest_results', 'team_b_points')) {
                $table->dropColumn(['team_b_points']);
            }
            if (Schema::hasColumn('fest_results', 'team_a_points')) {
                $table->dropColumn(['team_a_points']);
            }
            if (!Schema::hasColumn('fest_results', 'participant_name')) {
                $table->string('participant_name')->nullable();
            }
            if (!Schema::hasColumn('fest_results', 'college_name')) {
                $table->string('college_name')->nullable();
            }
            if (!Schema::hasColumn('fest_results', 'position')) {
                $table->unsignedInteger('position')->nullable();
            }
            if (!Schema::hasColumn('fest_results', 'points')) {
                $table->unsignedInteger('points')->default(0);
            }
        });
    }
};


