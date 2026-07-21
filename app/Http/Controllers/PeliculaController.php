<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use App\Http\Requests\StorePeliculaRequest;
use App\Http\Resources\PeliculaResource;
use Illuminate\Http\Request;

class PeliculaController extends Controller
{
    public function index()
    {
    return PeliculaResource::collection(Pelicula::paginate(10));
    }

    public function create()
    {
        //
    }

    
    public function store(StorePeliculaRequest $request)
    {
    $pelicula = Pelicula::create($request->validated());

    return new PeliculaResource($pelicula);
    }
    
    public function show(Pelicula $pelicula)
    {
    return new PeliculaResource($pelicula);
    }

    public function edit(Pelicula $pelicula)
    {
        //
    }

    public function update(Request $request, Pelicula $pelicula)
    {
    $pelicula->update($request->all());

    return new PeliculaResource($pelicula);
    }
    public function destroy(Pelicula $pelicula)
    {
    $pelicula->delete();

    return response()->json([
        'message' => 'Película eliminada correctamente'
    ]);
    }
}
