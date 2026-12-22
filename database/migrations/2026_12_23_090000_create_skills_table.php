<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->index()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('skill_practices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_id')->index()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->string('user_name');
            $table->unsignedInteger('minutes');
            $table->timestamp('practiced_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_practices');
        Schema::dropIfExists('skills');
    }
};
