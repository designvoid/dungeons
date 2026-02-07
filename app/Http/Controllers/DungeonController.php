<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDungeonRequest;
use App\Models\Dungeon;
use App\Models\TileDefinition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DungeonController extends Controller
{
    public function index(Request $request): Response
    {
        $dungeons = $request->user()
            ->dungeons()
            ->latest()
            ->get()
            ->map(fn (Dungeon $d) => [
                'id'         => $d->id,
                'name'       => $d->name,
                'grid_cols'  => $d->grid_cols,
                'grid_rows'  => $d->grid_rows,
                'tile_count' => $d->tileCount(),
                'updated_at' => $d->updated_at->diffForHumans(),
            ]);

        return Inertia::render('Dungeons/Index', [
            'dungeons' => $dungeons,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Dungeons/Create');
    }

    public function store(StoreDungeonRequest $request): RedirectResponse
    {
        $dungeon = $request->user()->dungeons()->create([
            'name'       => $request->name,
            'grid_cols'  => $request->input('grid_cols', 10),
            'grid_rows'  => $request->input('grid_rows', 8),
            'grid_state' => [],
        ]);

        return redirect()->route('dungeons.edit', $dungeon);
    }

    public function edit(Dungeon $dungeon): Response
    {
        $this->authorize('update', $dungeon);

        $tiles = TileDefinition::active()
            ->orderBy('name')
            ->get()
            ->map->toEditorFormat();

        return Inertia::render('Dungeons/Editor', [
            'tiles'   => $tiles,
            'dungeon' => $dungeon->toEditorFormat(),
        ]);
    }

    public function update(Request $request, Dungeon $dungeon): RedirectResponse
    {
        $this->authorize('update', $dungeon);

        $data = $request->validate([
            'name'        => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ]);

        $dungeon->update($data);

        return back();
    }

    public function destroy(Dungeon $dungeon): RedirectResponse
    {
        $this->authorize('delete', $dungeon);

        $dungeon->delete();

        return redirect()->route('dungeons.index');
    }
}
