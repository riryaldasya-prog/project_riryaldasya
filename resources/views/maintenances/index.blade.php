<!-- resources/views/maintenances/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <div class="brand">
                <h4><i class="bi bi-laptop"></i> LAB MONITOR</h4>
                <small>SIM Perawatan Lab</small>
            </div>
            <nav class="nav flex-column mt-4">
                <a href="{{ route('dashboard') }}" class="nav-link">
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
                <a href="{{ route('maintenances.index') }}" class="nav-link active">
                    <i class="bi bi-list"></i> Data Perawatan
                </a>
                <div class="logout">
                    <a href="{{ route('logout') }}" class="nav-link">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </nav>
        </div>

        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Riwayat Maintenance</h2>
                <span class="text-muted">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
            </div>

            <div class="table-custom">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID Maint</th>
                            <th>Perangkat</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th>Dokumentasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($maintenances as $m)
                            <tr>
                                <td>MNT-{{ $m->id_perawatan }}</td>
                                <td>{{ $m->item->nama_barang ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($m->tanggal_perawatan)->format('d/m/Y') }}</td>
                                <td>{{ $m->jenis_perawatan }}</td>
                                <td>
                                    <span class="badge bg-{{ $m->hasil == 'Berhasil' ? 'success' : 'warning' }}">
                                        {{ $m->hasil == 'Berhasil' ? 'Selesai' : 'Pending atau perlu tindak lanjut' }}
                                    </span>
                                </td>
                                <td>
                                    @if($m->dokumentasi_sebelum)
                                        <i class="bi bi-image"></i>
                                    @endif
                                    @if($m->dokumentasi_sesudah)
                                        <i class="bi bi-image"></i>
                                    @endif
                                    <span class="text-muted">Sblm Ssdh</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data perawatan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection