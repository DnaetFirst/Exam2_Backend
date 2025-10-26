<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolController extends Controller
{
    public function index(){ return DB::table('rol')->get(); }
    public function show($id){ $r=DB::table('rol')->where('id_rol',$id)->first(); return $r?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){
        $d=$r->validate(['id_usuario'=>'required|int','nombre'=>'required','descripcion'=>'nullable','nivel_prioridad'=>'nullable|int']);
        $id=DB::table('rol')->insertGetId($d,'id_rol'); return response()->json(['id_rol'=>$id],201);
    }
    public function update(Request $r,$id){ DB::table('rol')->where('id_rol',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('rol')->where('id_rol',$id)->delete(); return ['ok'=>true]; }

    public function asignarPermisos(Request $r, $id){
        $d=$r->validate(['permisos'=>'required|array']);
        foreach($d['permisos'] as $pid){
            try{ DB::table('rol_permiso')->insert(['id_rol'=>$id,'id_permiso'=>$pid]); }catch(\Throwable $e){}
        }
        return ['ok'=>true,'id_rol'=>$id,'permisos'=>count($d['permisos'])];
    }
}
