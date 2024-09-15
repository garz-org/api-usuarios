<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\User;
use Illuminate\Http\Request;
use Exception;
use App\Http\Requests\StorePersonaRequest;
use App\Http\Requests\UpdatePersonaRequest;

class PersonaController extends Controller
{
    public function personaNoEncontrada($id){
        $info = [
            'mensaje' => 'Persona no encontrada',
            'status' => 404
        ];
        return $info;   
    }

    public function modificarBD($persona){
        $info = [
            'mensaje' => $persona,
            'status' => 201
        ];
        return $info;
    }

    public function errorModificarBD($e){
        $info = [
            'mensaje' => 'Error al intentar modificar la BD',
            'excepción' => $e,
            'status' => 500
        ];
        return $info;
    }

    public function listar()
    {
        $personas = Persona::all();

        if($personas->isEmpty()){
            $info = [
                'mensaje' => 'No hay personas que mostrar',
                'status' => 200
            ];
            return response()->json($info, 200);
        }
        return response()->json($personas, 200);
    }

    public function buscar($id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            $info = $this->personaNoEncontrada($id);
            return response()->json($info, 404);
        }

        $info = [
            'persona' => $persona,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        try {
            $persona = Persona::create([
            'user_id' => $request->user_id,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'biografia' => $request->biografia,
            'foto' => $request->foto,
            'publico' => $request->publico
            ]);
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }
        
        $info = $this->modificarBD($persona);
        return response()->json($info, 201);
    }

    public function modificar(Request $request, $id)
    {
        $persona = persona::find($id);
        if (!$persona) {
            $info = $this->personaNoEncontrada($id);
            return response()->json($info, 404);
        }

        try {
            $persona->nombre = $request->nombre;
            $persona->apellido = $request->apellido;
            $persona->biografia = $request->biografia;
            $persona->foto = $request->foto;
            $persona->publico = $request->publico;
            $persona->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($persona);
        return response()->json($info, 201);
    }

    public function semiModificar(Request $request, $id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            $info = $this->personaNoEncontrada($id);
            return response()->json($info, 404);
        }

        if ($request->has('nombre')) 
            $persona->nombre = $request->nombre;

        if ($request->has('apellido')) 
            $persona->apellido = $request->apellido;

        if ($request->has('biografia')) 
            $persona->biografia = $request->biografia;

        if ($request->has('foto')) 
            $persona->foto = $request->foto;

        if ($request->has('publico')) 
            $persona->publico = $request->publico;

        $persona->save();

        $info = $this->modificarBD($persona);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            $info = $this->personaNoEncontrada($id);
            return response()->json($info, 404);
        }
        
        $persona->delete();
        $info = [
            'mensaje' => 'Persona eliminada',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}