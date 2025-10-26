<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GrupoMateriaController extends Controller
{
    public function index(){ return DB::table('grupo_materia')->get(); }
    public function show($id){ return response()->json(['message'=>'Use index con filtros (id_grupo, id_materia)'],400); }
    public function store(Request $r){
        $d=$r->validate(['id_grupo'=>'required|int','id_materia'=>'required|int','id_docente'=>'required|int']);
        DB::table('grupo_materia')->insert($d);
        return response()->json(['ok'=>true],201);
    }
    public function destroy($id){ return response()->json(['message'=>'Use body con id_grupo & id_materia'],400); }
}
