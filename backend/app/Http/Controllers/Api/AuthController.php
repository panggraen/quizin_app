<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {

            // Membuat akun pengguna.
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            // Statistik awal: 0 XP, Level 1, 0 koin.
            $stats = $user->stats()->create([]);

            // Ambil karakter awal berdasarkan statusnya,
            // bukan berdasarkan nama atau slug tertentu.
            $defaultCharacter = DB::table('characters')
                ->where('is_default', true)
                ->where('is_published', true)
                ->first();

            if ($defaultCharacter) {

                // Pengguna langsung memiliki karakter awal.
                DB::table('user_characters')->insert([
                    'user_id' => $user->id,
                    'character_id' => $defaultCharacter->id,
                    'obtained_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Aktifkan karakter tersebut pada profil.
                $stats->update([
                    'active_character_id' => $defaultCharacter->id,
                ]);
            }

            return $user;
        });

        // Membuat token login Sanctum.
        $token = $user->createToken(
            'quizin-mobile',
            ['*'],
            now()->addDays(30)
        )->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user' => $user->load('stats'),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $user->stats()->firstOrCreate([], [
            'total_xp' => 0,
            'level' => 1,
            'coin_balance' => 0,
        ]);

        $token = $user->createToken(
            'quizin-mobile',
            ['*'],
            now()->addDays(30)
        )->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'user' => $user->load('stats'),
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user()->load('stats'),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    }
}
