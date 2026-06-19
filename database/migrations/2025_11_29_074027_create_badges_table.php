<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type'); // membership, achievement, etc.
            $table->text('description')->nullable();
            $table->string('icon')->default('award');
            $table->string('color')->default('blue');
            $table->timestamp('awarded_at');
            $table->timestamp('expires_at')->nullable();
            $table->string('status')->default('active'); // active, expired, revoked
            $table->string('file_path')->nullable(); // Path to generated badge file
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badges');
    }
};