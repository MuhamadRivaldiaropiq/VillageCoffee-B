<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        if ($validate->fails()) {
            return response()->json([
                'error' => $validate->errors()
            ], 422);
        }
        try {
            $credentials = $validate->validated();

            if (!Auth::attempt($credentials)) {
                return response()->json(['message' => 'Invalid credentials'], 401);
            }

            $request->session()->regenerate();
            return response()->json([
                'message' => 'Login successful',
                'data' => Auth::user(),
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Login Failed'], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return response()->json(['message' => 'Logout successful'], 201);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Logout Failed'], 500);
        }
        // $session = DB::table('sessions')
        //     ->where('user_id', Auth::id())
        //     ->first();

        // $payload = unserialize(base64_decode($session->payload));
        // return response()->json([
        //     'user_id' => $session->user_id,
        //     'keys' => array_keys($payload),
        //     'raw' => $payload
        // ]);

    }

    public function checkAuth()
    {
        if (Auth::check() && Auth::id()) {
            return response()->json([
                'loggedIn' => true
            ], 200);
        }
    }
}
