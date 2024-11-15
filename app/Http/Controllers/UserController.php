<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Lcobucci\JWT\Parser;
use Illuminate\Support\Facades\Validator;
use App\Models\Persona;




class UserController extends Controller
{
    public function Register(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed'
        ]);

        if ($validation->fails()) {
            return response()->json($validation->errors(), 422);
        }

        return $this->createUser($request);
    }

    private function createUser($request)
    {
        $user = new User();
        $user->name = $request->post("name");
        $user->email = $request->post("email");
        $user->password = Hash::make($request->post("password"));
        $user->save();

        $persona = new Persona();
        $persona->id = $user->id;
        $persona->user_id = $user->id;
        $persona->nombre = $user->name;
        $persona->apellido = null;
        $persona->biografia = null;
        $persona->foto = null;
        $persona->publico = 0;
        $persona->save();

        return response()->json(['user' => $user, 'message' => 'User registered successfully'], 201);
    }

    public function ValidateToken(Request $request)
    {
        return auth('api')->user();
    }

    public function Logout(Request $request)
    {
        $request->user()->token()->revoke();
        return ['message' => 'Token Revoked'];


    }


}
