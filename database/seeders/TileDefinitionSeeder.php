<?php

namespace Database\Seeders;

use App\Models\TileDefinition;
use Illuminate\Database\Seeder;

class TileDefinitionSeeder extends Seeder
{
    // W = wall (1), F = floor (0)
    private const W = 1;
    private const F = 0;

    public function run(): void
    {
        $tiles = $this->getTileDefinitions();

        foreach ($tiles as $tile) {
            TileDefinition::updateOrCreate(
                ['slug' => $tile['slug']],
                $tile,
            );
        }
    }

    private function getTileDefinitions(): array
    {
        $W = self::W;
        $F = self::F;

        return [
            [
                'slug' => 'corridor',
                'name' => 'Corridor',
                'description' => 'Straight passage running north-south.',
                'tags' => ['corridor', 'basic'],
                'subgrid' => [
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                ],
            ],
            [
                'slug' => 'corner',
                'name' => 'Corner',
                'description' => 'L-shaped turn connecting north to east.',
                'tags' => ['corridor', 'basic'],
                'subgrid' => [
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$F,$F],
                    [$W,$W,$F,$F,$F,$F],
                    [$W,$W,$W,$W,$W,$W],
                    [$W,$W,$W,$W,$W,$W],
                ],
            ],
            [
                'slug' => 't_junction',
                'name' => 'T-Junction',
                'description' => 'Three-way intersection opening north, east, and west.',
                'tags' => ['corridor', 'intersection'],
                'subgrid' => [
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$F,$F,$F,$F,$F,$F],
                    [$F,$F,$F,$F,$F,$F],
                    [$W,$W,$W,$W,$W,$W],
                    [$W,$W,$W,$W,$W,$W],
                ],
            ],
            [
                'slug' => 'crossroads',
                'name' => 'Crossroads',
                'description' => 'Four-way intersection.',
                'tags' => ['corridor', 'intersection'],
                'subgrid' => [
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$F,$F,$F,$F,$F,$F],
                    [$F,$F,$F,$F,$F,$F],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                ],
            ],
            [
                'slug' => 'dead_end',
                'name' => 'Dead End',
                'description' => 'Corridor terminating in a small alcove.',
                'tags' => ['corridor', 'terminal', 'dead_end'],
                'subgrid' => [
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$F,$F,$F,$F,$W],
                    [$W,$F,$F,$F,$F,$W],
                    [$W,$F,$F,$F,$F,$W],
                    [$W,$F,$F,$F,$F,$W],
                    [$W,$W,$W,$W,$W,$W],
                ],
            ],
            [
                'slug' => 'half_corridor',
                'name' => 'Half Corridor',
                'description' => 'Corridor stub that terminates at the midpoint. Place two facing each other to create a full passage.',
                'tags' => ['corridor', 'half', 'stub'],
                'subgrid' => [
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$W,$W,$W,$W],
                    [$W,$W,$W,$W,$W,$W],
                    [$W,$W,$W,$W,$W,$W],
                ],
            ],
            [
                'slug' => 'half_room_r',
                'name' => 'Half Room',
                'description' => 'Room extending to the east edge. Place mirrored to create a full room spanning two tiles.',
                'tags' => ['room', 'half'],
                'subgrid' => [
                    [$W,$W,$W,$W,$W,$W],
                    [$W,$W,$F,$F,$F,$F],
                    [$W,$W,$F,$F,$F,$F],
                    [$W,$W,$F,$F,$F,$F],
                    [$W,$W,$F,$F,$F,$F],
                    [$W,$W,$W,$W,$W,$W],
                ],
            ],
            [
                'slug' => 'chamber',
                'name' => 'Chamber',
                'description' => 'Open room with four doorway-width openings.',
                'tags' => ['room', 'basic'],
                'subgrid' => [
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$F,$F,$F,$F,$W],
                    [$F,$F,$F,$F,$F,$F],
                    [$F,$F,$F,$F,$F,$F],
                    [$W,$F,$F,$F,$F,$W],
                    [$W,$W,$F,$F,$W,$W],
                ],
            ],
            [
                'slug' => 'wide_hall',
                'name' => 'Wide Hall',
                'description' => 'Large open hall with wide openings on all sides.',
                'tags' => ['room', 'large'],
                'subgrid' => [
                    [$W,$F,$F,$F,$F,$W],
                    [$F,$F,$F,$F,$F,$F],
                    [$F,$F,$F,$F,$F,$F],
                    [$F,$F,$F,$F,$F,$F],
                    [$F,$F,$F,$F,$F,$F],
                    [$W,$F,$F,$F,$F,$W],
                ],
            ],
            [
                'slug' => 'alcove',
                'name' => 'Alcove',
                'description' => 'Corridor with a wider central section.',
                'tags' => ['corridor', 'room'],
                'subgrid' => [
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$F,$F,$F,$F,$W],
                    [$W,$F,$F,$F,$F,$W],
                    [$W,$W,$F,$F,$W,$W],
                    [$W,$W,$F,$F,$W,$W],
                ],
            ],
        ];
    }
}
