<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermisoController extends Controller
{
    public function index(){ return DB::table('permiso')->get(); }
    public function show($id){ $row=DB::table('permiso')->where('id_permiso',$id)->first(); return $row?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){ $data=$r->all(); $id=DB::table('permiso')->insertGetId($data,'id_permiso'); return response()->json(['id_permiso'=>$id],201); }
    public function update(Request $r,$id){ DB::table('permiso')->where('id_permiso',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('permiso')->where('id_permiso',$id)->delete(); return ['ok'=>true]; }
}
