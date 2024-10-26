<?php

namespace App\Http\Controllers;

use App\Models\EsAmigoDe;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;

class EsAmigoDeController extends Controller
{
    public function modificarBD($amistad)
    {
        $info = [
            'mensaje' => $amistad,
            'status' => 201
        ];
        return $info;
    }

    public function errorModificarBD($e)
    {
        $info = [
            'mensaje' => 'Error al intentar modificar la BD',
            'excepción' => $e,
            'status' => 500
        ];
        return $info;
    }

    public function listar()
    {
        $amistades = EsAmigoDe::all();

        return response()->json($amistades, 200);
    }

    public function buscar($persona_id)
    {
        $amistades = EsAmigoDe::where('persona1_id', $persona_id)
            ->orWhere('persona2_id', $persona_id)
            ->get();

        $info = [
            'amistades' => $amistades,
            'status' => 200
        ];
        return response()->json($info, 200);
    }


    public function alta(Request $request)
    {
        try {
            $amistad = EsAmigoDe::create([
                'persona1_id' => $request->persona1_id,
                'persona2_id' => $request->persona2_id
            ]);
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($amistad);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $amistad = EsAmigoDe::findOrFail($id);

        $amistad->delete();
        $info = [
            'mensaje' => 'Amistad eliminada',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}