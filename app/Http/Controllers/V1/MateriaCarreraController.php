<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MateriaCarreraController extends Controller
{
    public function index(){ return DB::table('materia_carrera')->get(); }
    public function store(Request $r){
        $d=$r->validate(['id_materia'=>'required|int','id_carrera'=>'required|int','semestre'=>'nullable|int']);
        DB::table('materia_carrera')->insert($d);
        return response()->json(['ok'=>true],201);
    }
    public function destroy(Request $r){
        $d=$r->validate(['id_materia'=>'required|int','id_carrera'=>'required|int']);
        DB::table('materia_carrera')->where($d)->delete();
        return ['ok'=>true];
    }
    public function show($id){ return response()->json(['message'=>'Use index con filtros o destroy con body'],400); }
}
