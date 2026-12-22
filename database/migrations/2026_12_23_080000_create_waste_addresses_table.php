<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_addresses', function (Blueprint $table) {
            $table->id();
            $table->string('postcode', 6);
            $table->unsignedInteger('house_number');
            $table->string('addition', 10)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_addresses');
    }
};
