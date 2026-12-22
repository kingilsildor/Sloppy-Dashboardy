<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('widgets')->where('type', 'tasks')->update(['settings' => json_encode(['shared' => true])]);
    }

    public function down(): void
    {
        DB::table('widgets')->where('type', 'tasks')->update(['settings' => json_encode([])]);
    }
};
