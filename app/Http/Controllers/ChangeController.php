<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ChangeRequest;
use App\Models\Pemilih;
use App\Services\WhatsappService;

class ChangeController extends Controller
{
    public function index(){
        $items = ChangeRequest::with('pemilih')->latest()->paginate(20);
        return view('admin.changes', compact('items'));
    }

    public function approve($id, WhatsappService $wa){
        $cr = ChangeRequest::findOrFail($id);
        foreach(($cr->changes ?? []) as $field=>$val){ $cr->pemilih->{$field} = $val; }
        $cr->pemilih->save();
        $cr->status='approved'; $cr->save();
        // notify if phone available in related registration (not always present)
        $phone = $cr->pemilih->phone ?? null;
        if ($phone) $wa->send($phone, 'Perubahan data Anda telah disetujui oleh KPU Kota Jakarta Timur.');
        return back()->with('status','Perubahan disetujui');
    }

    public function reject($id, WhatsappService $wa){
        $cr = ChangeRequest::findOrFail($id);
        $cr->status='rejected'; $cr->save();
        $phone = $cr->pemilih->phone ?? null;
        if ($phone) $wa->send($phone, 'Permintaan perubahan data Anda ditolak.');
        return back()->with('status','Perubahan ditolak');
    }
}
