<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Pelicula;
use Illuminate\Http\Request;

class PeliculaViewController extends Controller
{
    public function index()
    {
        $peliculas = Pelicula::all();

        return view(
            'peliculas.index',
            compact('peliculas')
        );
    }

    public function store(Request $request)
    {
         $request->validate([

        'titulo'=>'required|max:255',

        'director'=>'required|max:255',

        'genero'=>'required|max:255'

    ]);   
        Pelicula::create($request->all());

        return redirect('/')
        ->with('success','Película creada correctamente');
    }

    public function update(Request $request,$id)
{
    $request->validate([

        'titulo'=>'required',

        'director'=>'required',

        'genero'=>'required'

    ]);

    $pelicula = Pelicula::find($id);

    if(!$pelicula){

        return redirect('/')
        ->with('error','Película no encontrada');

    }

    $pelicula->update([

        'titulo'=>$request->titulo,
        'director'=>$request->director,
        'genero'=>$request->genero

    ]);

    return redirect('/')
    ->with('success','Película actualizada correctamente');
}

    public function destroy($id)
    {
        Pelicula::destroy($id);

        return redirect('/')
        ->with('success','Película eliminada');
    }
}
