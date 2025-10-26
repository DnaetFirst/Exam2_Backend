<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarreraController extends Controller
{
    public function index(){ return DB::table('carrera')->get(); }
    public function show($id){ $row=DB::table('carrera')->where('id_carrera',$id)->first(); return $row?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){ $data=$r->all(); $id=DB::table('carrera')->insertGetId($data,'id_carrera'); return response()->json(['id_carrera'=>$id],201); }
    public function update(Request $r,$id){ DB::table('carrera')->where('id_carrera',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('carrera')->where('id_carrera',$id)->delete(); return ['ok'=>true]; }
}
