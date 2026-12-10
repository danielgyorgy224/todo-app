<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // új user regisztrálása
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8'
        ]);
    }

    // user bejelentkezése
    public function login(Request $request) {

    }

    // user adatainak lekérése
    public function me(Request $request) {
        return response()->json($request->user());
    }

    // user kijelentkeztetése
    public function logout(Request $request) {
        
    }
}
