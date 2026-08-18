<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="card-dashboard primary">
            <div class="label"><i class="bi bi-box"></i> Total Perangkat</div>
            <div class="number">{{ $totalPerangkat }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-dashboard success">
            <div class="label"><i class="bi bi-check-circle"></i> Kondisi Baik</div>
            <div class="number">{{ $kondisiBaik }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-dashboard danger">
            <div class="label"><i class="bi bi-exclamation-circle"></i> Rusak Total</div>
            <div class="number">{{ $rusakTotal }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-dashboard warning">
            <div class="label"><i class="bi bi-tools"></i> Perbaikan Ringan</div>
            <div class="number">{{ $perbaikanRingan }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-dashboard success">
            <div class="label"><i class="bi bi-check-circle"></i> Perawatan Selesai</div>
            <div class="number">{{ $perawatanSelesai }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-dashboard danger">
            <div class="label"><i class="bi bi-clock"></i> Perawatan Pending</div>
            <div class="number">{{ $perawatanPending }}</div>
        </div>
    </div>
</div>
@endsection
