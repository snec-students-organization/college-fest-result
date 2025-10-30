<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fest_results', function (Blueprint $table) {
            $table->id();
            $table->string('participant_name');
            $table->string('college_name');
            $table->string('event_name');
            $table->unsignedInteger('position');
            $table->unsignedInteger('points')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fest_results');
    }
};


