<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HorarioController extends Controller
{
    public function index(){ return DB::table('horario')->get(); }
    public function show($id){ $row=DB::table('horario')->where('id_horario',$id)->first(); return $row?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){ $data=$r->all(); $id=DB::table('horario')->insertGetId($data,'id_horario'); return response()->json(['id_horario'=>$id],201); }
    public function update(Request $r,$id){ DB::table('horario')->where('id_horario',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('horario')->where('id_horario',$id)->delete(); return ['ok'=>true]; }
}
