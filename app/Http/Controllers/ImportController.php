<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pemilih;

class ImportController extends Controller
{
    public function form(){ return view('admin.import'); }

    public function import(Request $request){
        $request->validate(['file'=>'required|file|mimes:csv,txt']);
        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');
        $header = null; $count=0;
        while(($line = fgets($handle)) !== false){
            $line = trim($line);
            if ($line==='') continue;
            $cols = array_map('trim', explode('#', $line));
            if (!$header){ $header=$cols; continue; }
            $row = array_combine($header, $cols);
            if (!$row) continue;
            Pemilih::updateOrCreate(['nik'=>$row['NIK'] ?? null], [
                'nkk'=>$row['NKK'] ?? null,
                'nama'=>$row['NAMA'] ?? null,
                'tempat_lahir'=>$row['TEMPAT LAHIR'] ?? null,
                'tanggal_lahir'=>$row['TANGGAL LAHIR'] ?? null,
                'sts_kawin'=>$row['STS KAWIN'] ?? null,
                'kelamin'=>$row['KELAMIN'] ?? null,
                'alamat'=>$row['ALAMAT'] ?? null,
                'rt'=>$row['RT'] ?? null,
                'rw'=>$row['RW'] ?? null,
                'disabilitas'=>$row['DISABILITAS'] ?? null,
                'ektp'=>$row['EKTP'] ?? null,
                'keterangan'=>$row['KETERANGAN'] ?? null,
                'sumber'=>$row['SUMBER'] ?? null,
                'tps'=>$row['TPS'] ?? null,
                'kecamatan'=>$row['KECAMATAN'] ?? null,
                'kelurahan'=>$row['KELURAHAN'] ?? null,
            ]);
            $count++;
        }
        fclose($handle);
        return back()->with('status',"Import selesai: $count baris.");
    }
}
