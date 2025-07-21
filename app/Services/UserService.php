<?php

namespace App\Services;

use App\Http\Resources\UsuarioResource;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Usuario;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAllUsers()
    {
        return $this->userRepository->getAll();
    }

    public function createUser(array $data)
    {
        return $this->userRepository->create($data);
    }

    public function updateUser($id, array $data)
    {
        return $this->userRepository->update($id, $data);
    }

    public function login(array $credentials)
    {
        $loginField = filter_var($credentials['userName'], FILTER_VALIDATE_EMAIL) ? 'email' : 'userName';

        // 1. Buscar usuario
        $usuario = Usuario::where($loginField, $credentials['userName'])->first();

        if (!$usuario || !\Illuminate\Support\Facades\Hash::check($credentials['password'], $usuario->passwd)) {
            return [
                'success' => false,
                'message' => 'Credenciales incorrectas'
            ];
        }

        // 3. Login correcto
        Auth::login($usuario);
        $token = $usuario->createToken('token')->plainTextToken;

        return [
            'success' => true,
            'usuario' => new UsuarioResource($usuario),
            'token' => $token
        ];
    }

    public function logout(Request $request)
    {

        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout exitoso']);
    }
}
