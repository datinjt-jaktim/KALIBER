@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4">
  <div class="bg-white p-6 rounded">
    <h2 class="text-xl font-bold mb-4">Import Pemilih (delimiter '#')</h2>
    @if(session('status'))<div class="bg-green-50 p-2 mb-3">{{ session('status') }}</div>@endif
    <form method="POST" action="{{ route('admin.import.do') }}" enctype="multipart/form-data">@csrf
      <input type="file" name="file" accept=".csv,.txt" required>
      <div class="mt-3"><button class="bg-gray-800 text-white px-4 py-2 rounded">Import</button></div>
    </form>
  </div>
</div>
@endsection
