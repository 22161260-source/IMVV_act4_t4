<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePeliculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'anio' => 'required|integer|min:1900|max:2100',
            'genero' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0'
        ];
    }
}