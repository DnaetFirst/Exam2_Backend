<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GrupoMateriaHorarioController extends Controller
{
    public function index(){ return DB::table('grupo_materia_horario')->get(); }
    public function show($id){ $r=DB::table('grupo_materia_horario')->where('id_gmh',$id)->first(); return $r?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){
        $d=$r->validate(['id_grupo'=>'required|int','id_materia'=>'required|int','id_horario'=>'required|int','id_aula'=>'required|int','activo'=>'nullable|boolean']);
        $id=DB::table('grupo_materia_horario')->insertGetId($d,'id_gmh'); return response()->json(['id_gmh'=>$id],201);
    }
    public function update(Request $r,$id){ DB::table('grupo_materia_horario')->where('id_gmh',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('grupo_materia_horario')->where('id_gmh',$id)->delete(); return ['ok'=>true]; }
}
