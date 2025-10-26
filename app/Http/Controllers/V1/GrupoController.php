<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GrupoController extends Controller
{
    public function index(){ return DB::table('grupo')->get(); }
    public function show($id){ $row=DB::table('grupo')->where('id_grupo',$id)->first(); return $row?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){ $data=$r->all(); $id=DB::table('grupo')->insertGetId($data,'id_grupo'); return response()->json(['id_grupo'=>$id],201); }
    public function update(Request $r,$id){ DB::table('grupo')->where('id_grupo',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('grupo')->where('id_grupo',$id)->delete(); return ['ok'=>true]; }
}
