<?php

namespace App\Http\Controllers;

use App\Models\PersonaModel;
use Illuminate\Http\Request;

class UsuariosController extends Controller
{
    
    public function index()
    {
        $datos = PersonaModel::all();
        return view('usuarios.Usuarios');
    }

    public function showUsuarios(){
        $datos = PersonaModel::all();
        return response()->json(['data' => $datos]);
    }

    public function SaveUsuarios(Request $res){
        
        $validateDate = $res->validate([
            'nombre' => 'required|string|max:30',
            'paterno' => 'required|string|max:30',
            'materno' => 'required|string|max:30',
            'ci' => 'required|integer|digits_between:5,15',
        ]);

        $persona = PersonaModel::create([
            'nombre' => $validateDate['nombre'],
            'paterno' => $validateDate['paterno'],
            'materno' => $validateDate['materno'],
            'ci' => $validateDate['ci'],
        ]);
        
        return response()->json(['success' => true, 'message' => 'Persona guardada correctamente']);
    }

    public function dateleUsuarios(int $id){
        $eliminardatos = PersonaModel::where('idPersona', $id)->delete();  
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PersonaModel $personaModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PersonaModel $personaModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PersonaModel $personaModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PersonaModel $personaModel)
    {
        //
    }
   
}
