<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MateriaController extends Controller
{
    public function index(){ return DB::table('materia')->get(); }
    public function show($id){ $row=DB::table('materia')->where('id_materia',$id)->first(); return $row?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){ $data=$r->all(); $id=DB::table('materia')->insertGetId($data,'id_materia'); return response()->json(['id_materia'=>$id],201); }
    public function update(Request $r,$id){ DB::table('materia')->where('id_materia',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('materia')->where('id_materia',$id)->delete(); return ['ok'=>true]; }
}
