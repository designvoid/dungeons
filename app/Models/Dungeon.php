<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dungeon extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'grid_cols',
        'grid_rows',
        'grid_state',
        'metadata',
        'is_generated',
        'seed',
    ];

    protected $casts = [
        'grid_state'   => 'array',
        'metadata'     => 'array',
        'is_generated' => 'boolean',
        'grid_cols'    => 'integer',
        'grid_rows'    => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTileAt(int $col, int $row): ?array
    {
        return ($this->grid_state ?? [])["{$col},{$row}"] ?? null;
    }

    public function setTileAt(int $col, int $row, string $tileId, int $rotation): void
    {
        $state = $this->grid_state ?? [];
        $state["{$col},{$row}"] = [
            'tile_id'  => $tileId,
            'rotation' => $rotation,
        ];
        $this->grid_state = $state;
    }

    public function removeTileAt(int $col, int $row): void
    {
        $state = $this->grid_state ?? [];
        unset($state["{$col},{$row}"]);
        $this->grid_state = $state;
    }

    public function tileCount(): int
    {
        return count($this->grid_state ?? []);
    }

    /**
     * Data suitable for sending to the frontend editor.
     */
    public function toEditorFormat(): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'grid_cols'   => $this->grid_cols,
            'grid_rows'   => $this->grid_rows,
            'grid_state'  => $this->grid_state ?? (object) [],
        ];
    }
}
