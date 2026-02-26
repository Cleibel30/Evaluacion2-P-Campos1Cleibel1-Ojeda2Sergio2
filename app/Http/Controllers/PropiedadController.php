<?php

namespace App\Http\Controllers;

use App\Models\Propiedad;
use App\Models\Zona;
use Illuminate\Http\Request;

class PropiedadController extends Controller
{
    
    public function index()
    {
        
        $propiedades = Propiedad::with('zona')->get();
        return view('propiedades.index', compact('propiedades'));
    }

    public function create()
    {
        $zonas = Zona::all();
        return view('propiedades.create', compact('zonas'));
    }

    

    public function store(Request $request)
    {
        $request->validate([
            'zona_id'         => 'required|exists:zonas,id',
            'direccion'       => 'required',
            'precio_alquiler' => 'required|numeric',
            'habitaciones'    => 'required|integer|min:1',
        ], [
            
            'zona_id.required'         => 'Debe seleccionar una zona válida.',
            'zona_id.exists'           => 'La zona seleccionada no existe en nuestros registros.',
            'direccion.required'       => 'La dirección de la propiedad es obligatoria.',
            'precio_alquiler.required' => 'El precio de alquiler es un campo obligatorio.',
            'precio_alquiler.numeric'  => 'El precio debe ser un valor numérico (ej: 250.00).',
            'habitaciones.required'    => 'Indique la cantidad de habitaciones.',
            'habitaciones.integer'     => 'El número de habitaciones debe ser un número entero.',
            'habitaciones.min'         => 'La propiedad debe tener al menos 1 habitación.',
        ]);

        
        Propiedad::create($request->all());

        return redirect()->route('propiedades.index')
            ->with('success', 'Propiedad registrada exitosamente.'); 
    }

    
    public function edit($id)
    {
        $propiedad = Propiedad::findOrFail($id);
        $zonas = Zona::all();
        return view('propiedades.edit', compact('propiedad', 'zonas'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'zona_id'         => 'required|exists:zonas,id',
            'direccion'       => 'required|string|max:255',
            'precio_alquiler' => 'required|numeric',
            'habitaciones'    => 'required|integer|min:1',
        ], [
            'direccion.required'       => 'No puede dejar la dirección vacía.',
            'precio_alquiler.numeric'  => 'El precio debe ser un número válido.',
            'habitaciones.min'         => 'El mínimo de habitaciones permitido es 1.',
        ]);

        $propiedad = Propiedad::findOrFail($id);
        $propiedad->update($request->all());

        return redirect()->route('propiedades.index')
            ->with('success', 'Propiedad actualizada correctamente.');
    }

    public function destroy($id)
    {
        $propiedad = Propiedad::findOrFail($id);
        $propiedad->delete();

        return redirect()->route('propiedades.index')
            ->with('success', 'Propiedad eliminada con éxito.');
    }
}