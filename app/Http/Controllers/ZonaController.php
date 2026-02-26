<?php

namespace App\Http\Controllers;

use App\Models\Zona;
use Illuminate\Http\Request;

class ZonaController extends Controller
{
    
    public function create()
    {
        return view('zonas.create');
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'nombre' => 'required|unique:zonas,nombre|max:255'
        ], [
            
            'nombre.required' => 'El nombre de la zona es obligatorio.',
            'nombre.unique'   => 'Esta zona ya se encuentra registrada en el sistema.',
            'nombre.max'      => 'El nombre de la zona no debe exceder los 255 caracteres.',
        ]);

        
        Zona::create($request->all());

        
        return redirect()->route('propiedades.create')
                         ->with('success', 'Zona creada exitosamente. Ahora puedes seleccionarla.');
    }
}