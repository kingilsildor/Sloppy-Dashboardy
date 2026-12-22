<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->string('task_title');
            $table->foreignId('user_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->string('user_name');
            $table->date('due_on');
            $table->timestamp('completed_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_completions');
    }
};
