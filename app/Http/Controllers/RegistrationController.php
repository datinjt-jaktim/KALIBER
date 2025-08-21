<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Services\WhatsappService;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    public function create()
    {
        $kecamatan = [
            'Cakung',
            'Cipayung',
            'Ciracas',
            'Duren Sawit',
            'Jatinegara',
            'Kramat Jati',
            'Makasar',
            'Matraman',
            'Pasar Rebo',
            'Pulo Gadung'
        ];
        $kelurahan = [
            'Cakung' => ['Cakung Barat', 'Cakung Timur', 'Jatinegara', 'Penggilingan', 'Pulo Gebang', 'Rawa Terate', 'Ujung Menteng'],
            'Cipayung' => ['Bambu Apus', 'Ceger', 'Cilangkap', 'Cipayung', 'Lubang Buaya', 'Munjul', 'Pondok Ranggon', 'Setu'],
            'Ciracas' => ['Cibubur', 'Ciracas', 'Kelapa Dua Wetan', 'Rambutan', 'Susukan'],
            'Duren Sawit' => ['Duren Sawit', 'Klender', 'Malaka Jaya', 'Malaka Sari', 'Pondok Bambu', 'Pondok Kelapa', 'Pondok Kopi'],
            'Jatinegara' => ['Bali Mester', 'Bidara Cina', 'Cipinang Besar Selatan', 'Cipinang Besar Utara', 'Cipinang Cempedak', 'Cipinang Muara', 'Kampung Melayu', 'Rawa Bunga'],
            'Kramat Jati' => ['Batu Ampar', 'Balekambang', 'Cawang', 'Cililitan', 'Kampung Tengah', 'Kramat Jati', 'Dukuh'],
            'Makasar' => ['Cipinang Melayu', 'Halim Perdana Kusuma', 'Kebon Pala', 'Makasar', 'Pinang Ranti'],
            'Matraman' => ['Kayu Manis', 'Kebon Manggis', 'Pal Meriam', 'Pisangan Baru', 'Utan Kayu Selatan', 'Utan Kayu Utara'],
            'Pasar Rebo' => ['Baru', 'Cijantung', 'Gedong', 'Kalisari', 'Pekayon'],
            'Pulo Gadung' => ['Cipinang', 'Jati', 'Jatinegara Kaum', 'Kayu Putih', 'Pisangan Timur', 'Pulo Gadung', 'Rawamangun'],
        ];
        return view('pemilih.daftar', compact('kecamatan', 'kelurahan'));
    }

    public function store(Request $request)
    {
        $kecamatan = [
            'Cakung',
            'Cipayung',
            'Ciracas',
            'Duren Sawit',
            'Jatinegara',
            'Kramat Jati',
            'Makasar',
            'Matraman',
            'Pasar Rebo',
            'Pulo Gadung'
        ];
        $kelurahan = [
            'Cakung' => ['Cakung Barat', 'Cakung Timur', 'Jatinegara', 'Penggilingan', 'Pulo Gebang', 'Rawa Terate', 'Ujung Menteng'],
            'Cipayung' => ['Bambu Apus', 'Ceger', 'Cilangkap', 'Cipayung', 'Lubang Buaya', 'Munjul', 'Pondok Ranggon', 'Setu'],
            'Ciracas' => ['Cibubur', 'Ciracas', 'Kelapa Dua Wetan', 'Rambutan', 'Susukan'],
            'Duren Sawit' => ['Duren Sawit', 'Klender', 'Malaka Jaya', 'Malaka Sari', 'Pondok Bambu', 'Pondok Kelapa', 'Pondok Kopi'],
            'Jatinegara' => ['Bali Mester', 'Bidara Cina', 'Cipinang Besar Selatan', 'Cipinang Besar Utara', 'Cipinang Cempedak', 'Cipinang Muara', 'Kampung Melayu', 'Rawa Bunga'],
            'Kramat Jati' => ['Batu Ampar', 'Balekambang', 'Cawang', 'Cililitan', 'Kampung Tengah', 'Kramat Jati', 'Dukuh'],
            'Makasar' => ['Cipinang Melayu', 'Halim Perdana Kusuma', 'Kebon Pala', 'Makasar', 'Pinang Ranti'],
            'Matraman' => ['Kayu Manis', 'Kebon Manggis', 'Pal Meriam', 'Pisangan Baru', 'Utan Kayu Selatan', 'Utan Kayu Utara'],
            'Pasar Rebo' => ['Baru', 'Cijantung', 'Gedong', 'Kalisari', 'Pekayon'],
            'Pulo Gadung' => ['Cipinang', 'Jati', 'Jatinegara Kaum', 'Kayu Putih', 'Pisangan Timur', 'Pulo Gadung', 'Rawamangun'],
        ];

        $data = $request->validate([
            'nkk'           => 'required|string|max:50',
            'nik'           => 'required|string|max:50',
            'nama'          => 'required|string|max:255',
            'tempat_lahir'  => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'sts_kawin'     => 'required|string|max:20',
            'kelamin'       => 'required|string|max:20',
            'alamat'        => 'required|string',
            'rt'            => 'nullable|string|max:10',
            'rw'            => 'nullable|string|max:10',
            'disabilitas'   => 'nullable|string|max:50',
            'ektp'          => 'nullable|string|max:50',
            'kecamatan'     => ['required', 'string', 'max:100', function ($attribute, $value, $fail) use ($kecamatan) {
                if (!in_array($value, $kecamatan)) {
                    $fail('Kecamatan tidak valid.');
                }
            }],
            'kelurahan'     => ['required', 'string', 'max:100', function ($attribute, $value, $fail) use ($kelurahan, $request) {
                $kec = $request->input('kecamatan');
                if (!isset($kelurahan[$kec]) || !in_array($value, $kelurahan[$kec])) {
                    $fail('Kelurahan tidak valid untuk kecamatan terpilih.');
                }
            }],
            'telp'          => 'nullable|string|max:20',
            'upload_ktp'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'upload_kk'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
        if ($request->hasFile('upload_ktp')) $data['upload_ktp'] = $request->file('upload_ktp')->store('ktp', 'public');
        if ($request->hasFile('upload_kk')) $data['upload_kk'] = $request->file('upload_kk')->store('kk', 'public');
        $data['status'] = 'pending';
        Registration::create($data);
        return redirect()->route('search.form')->with('status', 'Pengajuan pendaftaran terkirim');
    }

    public function index()
    {
        $items = Registration::latest()->paginate(20);
        return view('admin.registrations', compact('items'));
    }

    public function approve($id, WhatsappService $wa)
    {
        $reg = Registration::findOrFail($id);
        $reg->status = 'approved';
        $reg->save();
        $wa->send($reg->phone, 'TERIMA KASIH ATAS PENGAJUAN PERMOHONANNYA, ... (pesan lengkap)');
        return back()->with('status', 'Pendaftaran disetujui & WA dikirim');
    }

    public function reject($id, WhatsappService $wa)
    {
        $reg = Registration::findOrFail($id);
        $reg->status = 'rejected';
        $reg->save();
        $wa->send($reg->phone, 'Mohon maaf, pengajuan Anda ditolak.');
        return back()->with('status', 'Pendaftaran ditolak & WA dikirim');
    }
}
