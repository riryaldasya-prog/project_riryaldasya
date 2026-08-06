<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <div class="brand">
                <h4><i class="bi bi-laptop"></i> LAB MONITOR</h4>
                <small>SIM Perawatan Lab</small>
            </div>
            <nav class="nav flex-column mt-4">
                <a href="{{ route('dashboard') }}" class="nav-link active">
                    <i class="bi bi-house"></i> Home
                </a>
                <a href="{{ route('items.index') }}" class="nav-link">
                    <i class="bi bi-box"></i> Data Perangkat
                </a>
                <a href="{{ route('items.create') }}" class="nav-link">
                    <i class="bi bi-plus-circle"></i> Input Perangkat
                </a>
                <a href="{{ route('maintenances.create') }}" class="nav-link">
                    <i class="bi bi-tools"></i> Input Perawatan
                </a>
                <a href="{{ route('maintenances.index') }}" class="nav-link">
                    <i class="bi bi-list"></i> Data Perawatan
                </a>
                <div class="logout">
                    <a href="{{ route('logout') }}" class="nav-link">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dashboard</h2>
                <span class="text-muted">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
            </div>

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
        </div>
    </div>
</div>
@endsection