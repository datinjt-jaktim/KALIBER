@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto px-4">
  <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>
  <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded">Total Pemilih<br><div class="text-2xl font-bold">{{ $totalPemilih }}</div></div>
    <div class="bg-white p-4 rounded">Pending<br><div class="text-2xl font-bold">{{ $pending }}</div></div>
    <div class="bg-white p-4 rounded">Approved<br><div class="text-2xl font-bold">{{ $approved }}</div></div>
    <div class="bg-white p-4 rounded">Rejected<br><div class="text-2xl font-bold">{{ $rejected }}</div></div>
  </div>
  <div class="mt-6 bg-white p-4 rounded">
    <h3 class="font-semibold mb-3">Pemilih per Kecamatan</h3>
    <canvas id="kecChart"></canvas>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = @json(array_keys($kec->toArray()));
const data = @json(array_values($kec->toArray()));
new Chart(document.getElementById('kecChart'), {type:'bar', data:{labels:labels, datasets:[{label:'Pemilih', data:data}]}});
</script>
@endsection
