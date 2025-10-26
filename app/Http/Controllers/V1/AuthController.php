<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $data = $r->validate(['username'=>'required','password'=>'required']);
        if (!Auth::attempt($data)) return response()->json(['message'=>'Credenciales inválidas'], 401);
        $u = Auth::user();
        $t = $u->createToken('auth_token')->plainTextToken;
        return response()->json(['access_token'=>$t,'token_type'=>'Bearer','user'=>$u]);
    }
    public function me(Request $r){ return response()->json($r->user()); }
    public function logout(Request $r){ $r->user()->tokens()->delete(); return ['message'=>'Sesión cerrada']; }
}
