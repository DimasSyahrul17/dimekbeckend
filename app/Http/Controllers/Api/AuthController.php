<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        //validasi input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
        //kalau validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        //buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        //kembalikan response sukses
        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'data' => $user
            //'token' => $token,// jika menggunakan token untuk autentikasi
        ], 201);
    }

    /* Login Api */
    public function login(Request $request)
    {
        //validasi input
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        //kalau validasi gagal
        if ($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        //coba login
        if (!Auth::attempt($request->only('email', 'password'))){
            return response()->json([
                'success' => false,
                'message' => 'Email atau Password Salah',
            ], 401);
        }

        //ambil user yang login
        $user = User::where('email', $request->email)->first();

        //buat token untuk user
        //$token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => $user
            //'token' => $token, // jika menggunakan token untuk autentikasi
        ], 200);
    }

    /* Logout Api */
    public function logout(Request $request)
    {
       //hapus token yang digunakan untuk logout
       //$request->user()->currentAccessToken()->delete(); // jika menggunakan token untuk autentikasi

       return response()->json([
           'success' => true,
           'message' => 'Logout berhasil',
       ], 200);
    }
}