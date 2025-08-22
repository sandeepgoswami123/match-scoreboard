<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('set_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matchvolly_id')->constrained('matchvollies')->cascadeOnDelete();
            $table->unsignedTinyInteger('set_no');
            $table->unsignedTinyInteger('team1_score')->default(0);
            $table->unsignedTinyInteger('team2_score')->default(0);
            $table->timestamps();
            $table->unique(['matchvolly_id','set_no']);
        });
    }
    public function down(): void { Schema::dropIfExists('set_scores'); }
};
