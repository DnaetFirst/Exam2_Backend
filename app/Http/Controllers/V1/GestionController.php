<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GestionController extends Controller
{
    public function index(){ return DB::table('gestion')->get(); }
    public function show($id){ $row=DB::table('gestion')->where('id_gestion',$id)->first(); return $row?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){ $data=$r->all(); $id=DB::table('gestion')->insertGetId($data,'id_gestion'); return response()->json(['id_gestion'=>$id],201); }
    public function update(Request $r,$id){ DB::table('gestion')->where('id_gestion',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('gestion')->where('id_gestion',$id)->delete(); return ['ok'=>true]; }
}
