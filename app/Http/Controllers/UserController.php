<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key; // Tambahkan ini juga jika perlu di versi terbaru
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 422);
        }

        $validated = $validator->validated();

        // 2. Cek login ke database
        if (Auth::attempt($validated)) {
            $user = Auth::user(); // Ambil data user yang login
            
            $payload = [
                'name'  => $user->name,
                'role'  => 'admin',
                'iat'   => Carbon::now()->timestamp,
                'exp'   => Carbon::now()->addHours(2)->timestamp // Masa berlaku 2 jam
            ];

            // 3. Generate Token
            $token = JWT::encode($payload, env('JWT_SECRET_KEY'), 'HS256');

            return response()->json([
                'msg'  => 'token berhasil dibuat',
                'data' => 'Bearer ' . $token
            ], 200);
        }

        // 4. Response jika login gagal
        return response()->json([
            'msg' => 'Email atau password salah'
        ], 401);
    }
}