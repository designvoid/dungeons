<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaceTileRequest;
use App\Models\Dungeon;
use App\Models\TileDefinition;
use App\Services\PlacementValidator;
use Illuminate\Http\RedirectResponse;

class PlacementController extends Controller
{
    public function __construct(
        private PlacementValidator $validator,
    ) {}

    public function place(PlaceTileRequest $request, Dungeon $dungeon): RedirectResponse
    {
        $tile = TileDefinition::findOrFail($request->tile_id);
        $rotated = $tile->getRotated($request->rotation);

        $result = $this->validator->validate(
            $dungeon,
            $request->col,
            $request->row,
            $rotated['profiles'],
        );

        if (!$result->valid) {
            return back()->withErrors(['placement' => $result->reason]);
        }

        $dungeon->setTileAt($request->col, $request->row, $request->tile_id, $request->rotation);
        $dungeon->save();

        return back();
    }

    public function remove(Dungeon $dungeon, int $col, int $row): RedirectResponse
    {
        $this->authorize('update', $dungeon);

        if ($dungeon->getTileAt($col, $row) === null) {
            return back()->withErrors(['placement' => 'No tile at that position']);
        }

        $dungeon->removeTileAt($col, $row);
        $dungeon->save();

        return back();
    }
}
