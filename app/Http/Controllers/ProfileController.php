<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Profile asli (fase 3): akun login sebenarnya, bukan data contoh.
 */
class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('role');

        return view('profile.index', ['user' => $user]);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'nama_lengkap' => ['nullable', 'string', 'max:150'],
            'email' => [
                'nullable', 'email', 'max:150',
                Rule::unique('users', 'email')->ignore($user->id)->whereNull('deleted_at'),
            ],
        ]);

        $user->fill($data)->save();

        return response()->json([
            'nama_lengkap' => $user->nama_lengkap,
            'email' => $user->email,
        ]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password_hash)) {
            return response()->json([
                'message' => 'Password lama salah.',
                'errors' => ['current_password' => ['Password lama salah.']],
            ], 422);
        }

        $user->password_hash = Hash::make($data['password']);
        $user->save();

        return response()->json(['message' => 'Password berhasil diganti.']);
    }
}
