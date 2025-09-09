<?php

namespace App\Services;

use App\Http\Resources\UsuarioResource;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Services\LegacyAuthService;

class UserService
{
    protected $userRepository;
    protected $legacyAuthService;

    public function __construct(UserRepository $userRepository, LegacyAuthService $legacyAuthService)
    {
        $this->userRepository = $userRepository;
        $this->legacyAuthService = $legacyAuthService;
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

        if (!$usuario) {
            return [
                'success' => false,
                'message' => 'Credenciales incorrectas'
            ];
        }

        // 2. Comprobar el formato de la contraseña almacenada
        // Las contraseñas bcrypt comienzan con $2y$
        if (strpos($usuario->passwd, '$2y$') === 0) {
            // Es un hash bcrypt, usar Hash::check de Laravel
            if (!\Illuminate\Support\Facades\Hash::check($credentials['password'], $usuario->passwd)) {
                return [
                    'success' => false,
                    'message' => 'Credenciales incorrectas'
                ];
            }
        } else {
            // No es bcrypt, usar verificación legacy
            if (!$this->legacyAuthService->checkLegacyPassword($credentials['password'], $usuario)) {
                return [
                    'success' => false,
                    'message' => 'Credenciales incorrectas'
                ];
            }

            // Si la verificación legacy fue exitosa, actualizar al formato bcrypt
            $usuario->passwd = \Illuminate\Support\Facades\Hash::make($credentials['password']);
            $usuario->save();
        }

        // 3. Login correcto (tanto para bcrypt como para legacy)
        Auth::login($usuario);
        $tokenResult = $usuario->createToken('token');
        $token = $tokenResult->plainTextToken;
        $tokenModel = $tokenResult->accessToken;
        $tokenModel->expires_at = now()->addHours(8);
        $tokenModel->save();

        return [
            'success' => true,
            'usuario' => new UsuarioResource($usuario),
            'token' => $token
        ];
    }
    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        if ($token && method_exists($token, 'delete')) {
            $token->delete();
        }
        return response()->json(['message' => 'Logout exitoso']);
    }
}
