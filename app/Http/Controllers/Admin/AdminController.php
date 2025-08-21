<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Pemilih;
use App\Models\Registration;

class AdminController extends Controller
{
    public function dashboard(){
        $totalPemilih = Pemilih::count();
        $pending = Registration::where('status','pending')->count();
        $approved = Registration::where('status','approved')->count();
        $rejected = Registration::where('status','rejected')->count();
        $kec = Pemilih::selectRaw('kecamatan,COUNT(*) as total')->groupBy('kecamatan')->pluck('total','kecamatan');
        return view('admin.dashboard', compact('totalPemilih','pending','approved','rejected','kec'));
    }
}
