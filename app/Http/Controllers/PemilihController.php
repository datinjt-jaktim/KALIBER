<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pemilih;

class PemilihController extends Controller
{
    public function searchForm(){ return view('pemilih.search'); }

    public function search(Request $request){
        $request->validate(['q'=>'required']);
        $q = preg_replace('/\D/','',$request->q);
        $records = Pemilih::where('nik','like',"%$q%")->orWhere('nkk','like',"%$q%")->get();
        // mask last 8 digits
        foreach($records as $r){
            $r->nik_mask = $this->mask($r->nik);
            $r->nkk_mask = $this->mask($r->nkk);
        }
        $isNkk = strlen($q)==16;
        return view('pemilih.results', compact('records','isNkk','q'));
    }

    public function view($id){
        $p = Pemilih::findOrFail($id);
        $p->nik_mask = $this->mask($p->nik);
        $p->nkk_mask = $this->mask($p->nkk);
        return view('pemilih.detail', compact('p'));
    }

    private function mask($val){
        $v = preg_replace('/\D/','',$val ?? '');
        if (!$v) return '';
        if (strlen($v)<=8) return str_repeat('*', strlen($v));
        return substr($v,0, strlen($v)-8) . str_repeat('*',8);
    }
}
