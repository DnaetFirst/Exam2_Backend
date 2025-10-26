<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocenteController extends Controller
{
    public function index(){ return DB::table('docente')->get(); }
    public function show($id){ $row=DB::table('docente')->where('id_persona_docente',$id)->first(); return $row?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){ $data=$r->all(); $id=DB::table('docente')->insertGetId($data,'id_persona_docente'); return response()->json(['id_persona_docente'=>$id],201); }
    public function update(Request $r,$id){ DB::table('docente')->where('id_persona_docente',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('docente')->where('id_persona_docente',$id)->delete(); return ['ok'=>true]; }
}
