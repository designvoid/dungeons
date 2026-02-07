<?php

namespace App\Services;

use App\DTOs\PlacementResult;
use App\Models\Dungeon;
use App\Models\TileDefinition;

class PlacementValidator
{
    private const DIRS = [
        'N' => ['dq' => 0,  'dr' => -1],
        'S' => ['dq' => 0,  'dr' => 1],
        'E' => ['dq' => 1,  'dr' => 0],
        'W' => ['dq' => -1, 'dr' => 0],
    ];

    private const OPP = [
        'N' => 'S',
        'S' => 'N',
        'E' => 'W',
        'W' => 'E',
    ];

    /**
     * Validate whether a tile with given profiles can be placed at (col, row).
     */
    public function validate(
        Dungeon $dungeon,
        int $col,
        int $row,
        array $tileProfiles,
    ): PlacementResult {
        if ($col < 0 || $col >= $dungeon->grid_cols ||
            $row < 0 || $row >= $dungeon->grid_rows) {
            return PlacementResult::invalid('Out of bounds');
        }

        if ($dungeon->getTileAt($col, $row) !== null) {
            return PlacementResult::invalid('Cell already occupied');
        }

        $edges = [];
        $hasConflict = false;
        $hasConnection = false;

        foreach (self::DIRS as $dir => $delta) {
            $nc = $col + $delta['dq'];
            $nr = $row + $delta['dr'];
            $myProfile = $tileProfiles[$dir];

            // Map boundary
            if ($nc < 0 || $nc >= $dungeon->grid_cols ||
                $nr < 0 || $nr >= $dungeon->grid_rows) {
                if (TileProfileDeriver::isAllSolid($myProfile)) {
                    $edges[$dir] = 'wall';
                } else {
                    $edges[$dir] = 'edge_open';
                    $hasConflict = true;
                }
                continue;
            }

            // Empty neighbour
            $neighborData = $dungeon->getTileAt($nc, $nr);
            if ($neighborData === null) {
                $edges[$dir] = TileProfileDeriver::hasOpen($myProfile) ? 'open_unmatched' : 'wall';
                continue;
            }

            // Occupied neighbour — resolve its rotated profile on the shared edge
            $neighborTile = TileDefinition::find($neighborData['tile_id']);
            if (!$neighborTile) {
                $edges[$dir] = 'wall';
                continue;
            }

            $neighborRotated = $neighborTile->getRotated($neighborData['rotation']);
            $neighborProfile = $neighborRotated['profiles'][self::OPP[$dir]];

            $match = TileProfileDeriver::profilesMatch($myProfile, $neighborProfile);
            $hasOpen = TileProfileDeriver::hasOpen($myProfile);

            if ($match && $hasOpen) {
                $edges[$dir] = 'connected';
                $hasConnection = true;
            } elseif ($match) {
                $edges[$dir] = 'wall';
            } else {
                $edges[$dir] = 'conflict';
                $hasConflict = true;
            }
        }

        $isFirstTile = $dungeon->tileCount() === 0;
        $valid = !$hasConflict && ($isFirstTile || $hasConnection);

        if ($hasConflict) {
            return PlacementResult::invalid('Edge profile conflict with adjacent tile');
        }

        if (!$isFirstTile && !$hasConnection) {
            return PlacementResult::invalid('Tile must connect to the existing dungeon');
        }

        return PlacementResult::success($edges);
    }
}
