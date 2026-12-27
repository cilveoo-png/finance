<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Services\DemoData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class AuthController extends Controller {
    public function register(Request $r, DemoData $demo) {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
        ]);
        $user = DB::transaction(function () use ($data, $demo) {
            $user = User::create($data);
            $demo->createFor($user);
            return $user;
        });
        Auth::login($user);
        $r->session()->regenerate();
        return response()->json($user->fresh(), 201);
    }
    public function login(Request $r) {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($data)) return response()->json(['message' => 'Неверный email или пароль'], 422);
        $r->session()->regenerate();
        return $r->user();
    }
    public function logout(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return response()->noContent();
    }
}
