<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelicula;
use Illuminate\Http\Request;

class PeliculaController extends Controller
{
    public function index()
    {
        return response()->json(
            Pelicula::all(),
            200
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'titulo'=>'required',

            'director'=>'required',

            'genero'=>'required'

        ]);

        $pelicula = Pelicula::create($request->all());

        return response()->json([
            'mensaje'=>'Película creada',
            'data'=>$pelicula
        ],201);
    }

    public function show($id)
    {
        $pelicula = Pelicula::find($id);

        if(!$pelicula){

            return response()->json([
                'mensaje'=>'No encontrada'
            ],404);

        }

        return response()->json($pelicula);
    }

    public function update(Request $request,$id)
    {
        $pelicula = Pelicula::find($id);

        if(!$pelicula){

            return response()->json([
                'mensaje'=>'No encontrada'
            ],404);

        }

        $pelicula->update($request->all());

        return response()->json([
            'mensaje'=>'Película actualizada',
            'data'=>$pelicula
        ]);
    }

    public function destroy($id)
    {
        $pelicula = Pelicula::find($id);

        if(!$pelicula){

            return response()->json([
                'mensaje'=>'No encontrada'
            ],404);

        }

        $pelicula->delete();

        return response()->json([
            'mensaje'=>'Película eliminada'
        ]);
    }
}