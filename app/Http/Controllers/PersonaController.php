<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\User;
use Illuminate\Http\Request;
use Exception;
use App\Http\Requests\StorePersonaRequest;
use App\Http\Requests\UpdatePersonaRequest;
use Illuminate\Support\Str;

class PersonaController extends Controller
{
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

        return response()->json($personas, 200);
    }

    public function buscar($id)
    {
        $persona = Persona::findOrFail($id);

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
        $persona = persona::findOrFail($id);

        
        
        try {
            $persona->nombre = $request->post("nombre");
            $persona->apellido = $request->post("apellido");
            $persona->biografia = $request->post("biografia");
    
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $fileExtension = $file->getClientOriginalExtension();
                $fileName = Str::random(50) . "." . $fileExtension;
                $destinationPath = 'imagenes';
                $file->move($destinationPath, $fileName);
                $persona->foto = $fileName;
            }
    
            $persona->publico = $request->publico;
            $persona->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($persona);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $persona = Persona::findOrFail($id);
        
        $persona->delete();
        $info = [
            'mensaje' => 'Persona eliminada',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}