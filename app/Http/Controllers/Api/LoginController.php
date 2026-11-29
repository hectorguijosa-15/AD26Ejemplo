<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class LoginController extends Controller
{

    #[OA\Post(
        path: "/api/login",
        summary: "Iniciar sesión",
        tags: ["Autenticacion"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(ref: "#/components/schemas/User")
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Inicio de sesión exitoso"),
            new OA\Response(response: 401, description: "Credenciales inválidas")
        ]
    )]

    public function store(Request $request){
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required'
        ]);
        $user = User::where('email', $request->correo)->first();
        if(!$user || !Hash::check($request->contraseña, $user->password)){
            return response()->json(['message' => 'Credenciales Invalidas'], Response::HTTP_UNAUTHORIZED);
        }

        return response()->json([
            'data' => [
                'atributos' =>[
                    'id' => $user->id,
                    'nombre' => $user->name,
                    'correo' => $user->email,
                ],
                'token' => $user->createToken($request)->plainTextToken,
            ],
        ], Response::HTTP_OK);
    }
}
