<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('match_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matchvolly_id')->constrained('matchvollies')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->unsignedSmallInteger('kills')->default(0);
            $table->unsignedSmallInteger('digs')->default(0);
            $table->unsignedSmallInteger('aces')->default(0);
            $table->unsignedSmallInteger('assists')->default(0);
            $table->unsignedSmallInteger('blocks')->default(0);
            $table->unsignedTinyInteger('service')->default(0);
            $table->timestamps();
            $table->unique(['matchvolly_id','team_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('match_stats'); }
};
