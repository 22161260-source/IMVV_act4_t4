<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PeliculaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'director' => $this->director,
            'anio' => $this->anio,
            'genero' => $this->genero,
            'precio' => $this->precio,
        ];
    }
}