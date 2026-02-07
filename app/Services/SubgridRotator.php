<?php

namespace App\Services;

class SubgridRotator
{
    /**
     * Rotate a square 2D grid 90° clockwise, `times` times.
     */
    public static function rotate(array $grid, int $times): array
    {
        $times = (($times % 4) + 4) % 4;

        for ($t = 0; $t < $times; $t++) {
            $n = count($grid);
            $rotated = [];

            for ($r = 0; $r < $n; $r++) {
                $rotated[$r] = [];
                for ($c = 0; $c < $n; $c++) {
                    $rotated[$r][$c] = $grid[$n - 1 - $c][$r];
                }
            }

            $grid = $rotated;
        }

        return $grid;
    }
}
