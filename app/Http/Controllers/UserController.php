<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\UsuarioResource;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getAllUsers();
        return response()->json(UsuarioResource::collection($users));
    }

    public function login(Request $request)
    {
        $credentials = $request->only('userName', 'password');
        $response = $this->userService->login($credentials);

        if ($response['success']) {
            return response()->json($response, 200);
        }

        return response()->json($response, 401);
    }

    public function logout(Request $request)
    {
        return $this->userService->logout($request);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:usuarios,email',
            'nombre' => 'nullable|string',
            'apellido' => 'nullable|string',
            'password' => 'required|string|min:8',
            'aplicaciones' => 'array',
            'rol' => 'required|array',
            'rol.id' => 'required|integer|exists:roles,id',
            'estado' => 'required|boolean',
            'username' => 'required|string',
            'grupos' => 'array',
            'cta_contable' => 'nullable|string',
            'telefono' => 'nullable|string',
            'direccion' => 'nullable|string',
            'localidad' => 'nullable|string',
            'provincia' => 'nullable|string',
            'CIF' => 'nullable|string',
            'CP' => 'nullable|string',
            'paisCompany' => 'nullable|string',
        ], [
            'email.unique' => 'El correo electrónico ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'email.email' => 'El correo electrónico debe tener un formato válido.',
        ]);

        $usuario = $this->userService->createUser($validated);

        return response()->json([
            'success' => true,
            'message' => 'Usuario creado exitosamente',
            'usuario' => new UsuarioResource($usuario),
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(
            [
                'email' => 'required|email|unique:usuarios,email,' . $id,
                'nombre' => 'nullable|string',
                'apellido' => 'nullable|string',
                'aplicaciones' => 'array',
                'password' => 'required|string|min:8',
                'rol' => 'required|array',
                'rol.id' => 'required|integer|exists:roles,id',
                'estado' => 'required|boolean',
                'username' => 'required|string',
                'cta_contable' => 'nullable|string',
                'grupos' => 'array',
                'telefono' => 'nullable|string',
                'direccion' => 'nullable|string',
                'localidad' => 'nullable|string',
                'provincia' => 'nullable|string',
                'CIF' => 'nullable|string',
                'CP' => 'nullable|string',
                'paisCompany' => 'nullable|string',
            ],
            [
                'email.unique' => 'El correo electrónico ya está registrado.',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
                'email.email' => 'El correo electrónico debe tener un formato válido.',
            ]
        );

        $usuario = $this->userService->updateUser($id, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Usuario actualizado exitosamente',
            'usuario' => new UsuarioResource($usuario),
        ]);
    }

    public function check()
    {
        $user = auth()->user();
        $user->logged = true;

        return response()->json($user, 200);
    }
}
