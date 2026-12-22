<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const int COLUMNS = 12;

    private const int ROWS = 6;

    public function up(): void
    {
        Schema::table('widgets', function (Blueprint $table) {
            $table->unsignedSmallInteger('screen')->default(0);
        });

        DB::table('widgets')->orderBy('y')->orderBy('x')->get()
            ->groupBy('user_id')
            ->each($this->moveOverflowToNewScreens(...));
    }

    public function down(): void
    {
        Schema::table('widgets', function (Blueprint $table) {
            $table->dropColumn('screen');
        });
    }

    /**
     * @param  Collection<int, stdClass>  $widgets
     */
    private function moveOverflowToNewScreens(Collection $widgets): void
    {
        $screen = 1;
        $x = 0;
        $y = 0;
        $rowHeight = 0;

        foreach ($widgets->filter(fn (stdClass $widget) => $widget->y + $widget->h > self::ROWS) as $widget) {
            if ($x + $widget->w > self::COLUMNS) {
                $x = 0;
                $y += $rowHeight;
                $rowHeight = 0;
            }

            if ($y + $widget->h > self::ROWS) {
                $screen++;
                $x = 0;
                $y = 0;
                $rowHeight = 0;
            }

            DB::table('widgets')->where('id', $widget->id)->update(['screen' => $screen, 'x' => $x, 'y' => $y]);

            $x += $widget->w;
            $rowHeight = max($rowHeight, $widget->h);
        }
    }
};
