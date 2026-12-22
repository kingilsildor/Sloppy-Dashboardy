<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('weight')->default('normal');
        });

        Schema::table('task_completions', function (Blueprint $table) {
            $table->unsignedSmallInteger('points')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('task_completions', function (Blueprint $table) {
            $table->dropColumn('points');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('weight');
        });
    }
};
