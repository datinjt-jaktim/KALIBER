@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto px-4">
  <h2 class="text-xl font-bold mb-4">Pengajuan Perubahan</h2>
  <table class="w-full text-sm border"><thead class="bg-gray-100"><tr><th class="p-2">Waktu</th><th class="p-2">Pemilih</th><th class="p-2">Perubahan</th><th class="p-2">Status</th><th class="p-2">Aksi</th></tr></thead><tbody>@foreach($items as $it)<tr><td class="p-2">{{ $it->created_at }}</td><td class="p-2">{{ $it->pemilih->nama ?? '-' }}</td><td class="p-2"><pre class="text-xs">{{ json_encode($it->changes, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></td><td class="p-2">{{ $it->status }}</td><td class="p-2"><form method="POST" action="{{ route('admin.changes.approve',$it->id) }}">@csrf<button class="bg-green-600 text-white px-2 py-1 rounded">ACC</button></form></td></tr>@endforeach</tbody></table>@endsection
