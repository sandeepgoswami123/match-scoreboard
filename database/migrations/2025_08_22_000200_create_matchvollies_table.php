<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('matchvollies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team1_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('team2_id')->constrained('teams')->cascadeOnDelete();
            $table->enum('status', ['scheduled','ongoing','finished'])->default('scheduled');
            $table->unsignedTinyInteger('current_set')->default(1);
            $table->timestamp('starts_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('matchvollies'); }
};
