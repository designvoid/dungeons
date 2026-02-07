<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDungeonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:255'],
            'grid_cols' => ['sometimes', 'integer', 'min:4', 'max:30'],
            'grid_rows' => ['sometimes', 'integer', 'min:4', 'max:30'],
        ];
    }
}
