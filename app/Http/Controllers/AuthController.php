<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Etudiant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 1. Rechercher d'abord un administrateur
        $account = User::where('email', $data['email'])->first();

        if ($account && Hash::check($data['password'], $account->password)) {
            $role = $account->role ?: 'admin';

            return $this->createLoginResponse($account, $role);
        }

        // 2. Sinon, rechercher un étudiant
        $account = Etudiant::where('email', $data['email'])->first();

        if ($account && Hash::check($data['password'], $account->password)) {
            return $this->createLoginResponse($account, 'etudiant');
        }

        // 3. Identifiants incorrects
        throw ValidationException::withMessages([
            'email' => ['Email ou mot de passe incorrect.'],
        ]);
    }

    private function createLoginResponse($account, string $role): JsonResponse
    {
        $name = $account->getAttribute('name');

        if (!$name) {
            $name = trim(
                ($account->getAttribute('first_name') ?? '') . ' ' .
                ($account->getAttribute('last_name') ?? '')
            );
        }

        if (!$name) {
            $name = 'Étudiant';
        }

        $user = [
            'id' => $account->id,
            'name' => $name,
            'email' => $account->email,
            'role' => $role,
        ];

        if ($role === 'etudiant') {
            $user['first_name'] = $account->getAttribute('first_name');
            $user['gender'] = $account->getAttribute('gender');
            $user['promotion'] = $account->getAttribute('promotion');
        }

        return response()->json([
            'message' => 'Connexion réussie.',
            'user' => $user,
            'token' => $account->createToken('auth_token')->plainTextToken,
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $account = $request->user();

        $role = $account instanceof User
            ? ($account->role ?: 'admin')
            : 'etudiant';

        return $this->createLoginResponse($account, $role);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.',
        ]);
    }
}
