<?php

namespace App\Services;

class TileProfileDeriver
{
    /**
     * Derive edge profiles from a square subgrid.
     *
     * Each edge is divided into 3 segments. A segment is 'open' if all
     * sub-cells in that segment are floor (0), otherwise 'solid'.
     *
     * @param  array<array<int>>  $subgrid  Square 2D array (e.g. 6×6) of 0 (floor) and 1 (wall)
     * @return array{N: string[], E: string[], S: string[], W: string[]}
     */
    public static function derive(array $subgrid): array
    {
        $n = count($subgrid);
        $segSize = (int) ($n / 3);

        return [
            'N' => self::segmentize(fn (int $i) => $subgrid[0][$i], $n, $segSize),
            'S' => self::segmentize(fn (int $i) => $subgrid[$n - 1][$i], $n, $segSize),
            'W' => self::segmentize(fn (int $i) => $subgrid[$i][0], $n, $segSize),
            'E' => self::segmentize(fn (int $i) => $subgrid[$i][$n - 1], $n, $segSize),
        ];
    }

    /**
     * Check if two profiles match (all 3 segments identical).
     */
    public static function profilesMatch(array $a, array $b): bool
    {
        return $a[0] === $b[0] && $a[1] === $b[1] && $a[2] === $b[2];
    }

    /**
     * Check if a profile has any open segments.
     */
    public static function hasOpen(array $profile): bool
    {
        return in_array('open', $profile, true);
    }

    /**
     * Check if a profile is entirely solid.
     */
    public static function isAllSolid(array $profile): bool
    {
        return !self::hasOpen($profile);
    }

    /**
     * Split an edge into 3 segments and classify each.
     */
    private static function segmentize(callable $extract, int $n, int $segSize): array
    {
        $segments = [];

        for ($s = 0; $s < 3; $s++) {
            $allFloor = true;

            for ($i = $s * $segSize; $i < ($s + 1) * $segSize; $i++) {
                if ($extract($i) !== 0) {
                    $allFloor = false;
                    break;
                }
            }

            $segments[] = $allFloor ? 'open' : 'solid';
        }

        return $segments;
    }
}
