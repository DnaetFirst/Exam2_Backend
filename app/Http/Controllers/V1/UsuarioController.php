<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    public function index(){
        return DB::table('usuario')->select('id_usuario','username','email','estado')->orderBy('id_usuario')->get();
    }
    public function show($id){
        $u = DB::table('usuario')->where('id_usuario',$id)->first();
        return $u ?: response()->json(['message'=>'No encontrado'],404);
    }
    public function store(Request $r){
        $d = $r->validate(['id_persona'=>'required|integer','username'=>'required','email'=>'nullable|email','password'=>'required|min:4']);
        $id = DB::table('usuario')->insertGetId([
            'id_persona'=>$d['id_persona'],
            'username'=>$d['username'],
            'email'=>$d['email'] ?? null,
            'password_hash'=>DB::raw("crypt('".$d['password']."', gen_salt('bf'))"),
            'estado'=>true,
            'creado_en'=>DB::raw('now()'),
            'actualizado_en'=>DB::raw('now()'),
        ],'id_usuario');
        return response()->json(['id_usuario'=>$id],201);
    }
    public function update(Request $r,$id){
        $d = $r->validate([
            'username'=>'sometimes',
            'email'=>'sometimes|nullable|email',
            'password'=>'sometimes|min:4',
            'estado'=>'sometimes|boolean'
        ]);
        $p=[];
        if(isset($d['username'])) $p['username']=$d['username'];
        if(array_key_exists('email',$d)) $p['email']=$d['email'];
        if(isset($d['password'])) $p['password_hash']=DB::raw("crypt('".$d['password']."', gen_salt('bf'))");
        if(isset($d['estado'])) $p['estado']=$d['estado'];
        $p['actualizado_en']=DB::raw('now()');
        DB::table('usuario')->where('id_usuario',$id)->update($p);
        return ['ok'=>true];
    }
    public function destroy($id){
        DB::table('usuario')->where('id_usuario',$id)->delete();
        return ['ok'=>true];
    }
}
