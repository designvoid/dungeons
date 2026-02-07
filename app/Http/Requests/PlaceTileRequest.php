<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlaceTileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('dungeon'));
    }

    public function rules(): array
    {
        return [
            'col'      => ['required', 'integer', 'min:0'],
            'row'      => ['required', 'integer', 'min:0'],
            'tile_id'  => ['required', 'uuid', 'exists:tile_definitions,id'],
            'rotation' => ['required', 'integer', 'min:0', 'max:3'],
        ];
    }
}
