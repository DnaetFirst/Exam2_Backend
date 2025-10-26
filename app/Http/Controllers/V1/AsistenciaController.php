<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsistenciaController extends Controller
{
    public function index(){ return DB::table('asistencia')->orderBy('marcado_en','desc')->limit(200)->get(); }
    public function show($id){ $r=DB::table('asistencia')->where('id_asistencia',$id)->first(); return $r?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){
        $d=$r->validate(['id_gmh'=>'required|int','metodo'=>'nullable','fecha_hora_local'=>'nullable','ip_origen'=>'nullable','estado'=>'nullable','observacion'=>'nullable']);
        DB::table('asistencia')->insert([
            'id_gmh'=>$d['id_gmh'],
            'metodo'=>$d['metodo'] ?? 'QR_ONLINE',
            'fecha_hora_local'=>$d['fecha_hora_local'] ?? null,
            'observacion'=>$d['observacion'] ?? null
        ]);
        return ['ok'=>true];
    }
    public function marcar(Request $r){
        $d=$r->validate(['id_gmh'=>'required|int','metodo'=>'nullable','fecha_hora_local'=>'nullable','ip_origen'=>'nullable']);
        $row = DB::select('SELECT * FROM sp_marcar_asistencia(?, ?, ?, ?)', [
            $d['id_gmh'], $d['metodo'] ?? 'QR_ONLINE', $d['fecha_hora_local'] ?? null, $d['ip_origen'] ?? null
        ]);
        return $row;
    }
}
