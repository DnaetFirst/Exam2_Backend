<?php
namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AulaController extends Controller
{
    public function index(){ return DB::table('aula')->get(); }
    public function show($id){ $row=DB::table('aula')->where('id_aula',$id)->first(); return $row?:response()->json(['message'=>'No encontrado'],404); }
    public function store(Request $r){ $data=$r->all(); $id=DB::table('aula')->insertGetId($data,'id_aula'); return response()->json(['id_aula'=>$id],201); }
    public function update(Request $r,$id){ DB::table('aula')->where('id_aula',$id)->update($r->all()); return ['ok'=>true]; }
    public function destroy($id){ DB::table('aula')->where('id_aula',$id)->delete(); return ['ok'=>true]; }
}
