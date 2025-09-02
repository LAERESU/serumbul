@extends('admin.layout')
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-header">
  <h1>Dashboard Admin</h1>
</div>
<div class="card-grid">
  <div class="card"><h3>Total Kegiatan</h3><p>{{ $totalKegiatan ?? 0 }}</p></div>
  <div class="card"><h3>Total Data Desa</h3><p>{{ $totalDokumen ?? 0 }}</p></div>
  <div class="card"><h3>Total Lembaga</h3><p>{{ $totalLembaga ?? 0 }}</p></div>
</div>
@endsection
