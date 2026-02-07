<?php

namespace App\Models;

use App\Services\TileProfileDeriver;
use App\Services\SubgridRotator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TileDefinition extends Model
{
    use HasUuids;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'subgrid',
        'profiles',
        'tags',
        'metadata',
        'is_active',
    ];

    protected $casts = [
        'subgrid'   => 'array',
        'profiles'  => 'array',
        'tags'      => 'array',
        'metadata'  => 'array',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (TileDefinition $tile) {
            $tile->profiles = TileProfileDeriver::derive($tile->subgrid);
        });
    }

    /**
     * Get this tile's subgrid and profiles at a given rotation.
     */
    public function getRotated(int $rotation): array
    {
        $subgrid = SubgridRotator::rotate($this->subgrid, $rotation);

        return [
            'id'       => $this->id,
            'slug'     => $this->slug,
            'name'     => $this->name,
            'subgrid'  => $subgrid,
            'profiles' => TileProfileDeriver::derive($subgrid),
            'rotation' => $rotation,
        ];
    }

    /**
     * Data suitable for sending to the frontend.
     */
    public function toEditorFormat(): array
    {
        return [
            'id'          => $this->id,
            'slug'        => $this->slug,
            'name'        => $this->name,
            'description' => $this->description,
            'subgrid'     => $this->subgrid,
            'profiles'    => $this->profiles,
            'tags'        => $this->tags ?? [],
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeTagged(Builder $query, string $tag): Builder
    {
        return $query->whereJsonContains('tags', $tag);
    }
}
