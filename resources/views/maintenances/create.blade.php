<!-- resources/views/maintenances/create.blade.php -->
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
                <a href="{{ route('maintenances.create') }}" class="nav-link active">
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

        <div class="col-md-10 main-content">
            <h2 class="mb-4">Input Log Perawatan</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('maintenances.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal_perawatan" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Ruang</label>
                                <input type="text" name="nama_ruang" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Perangkat</label>
                                <select name="id_barang" class="form-select" required>
                                    <option value="">Pilih Perangkat</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id_barang }}">{{ $item->nama_barang }} ({{ $item->kode_barang }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Perawatan</label>
                                <select name="jenis_perawatan" class="form-select" required>
                                    <option value="Cek Kondisi UPS">Cek Kondisi UPS</option>
                                    <option value="Install Ulang Windows">Install Ulang Windows</option>
                                    <option value="Pembersihan Hardware">Pembersihan Hardware</option>
                                    <option value="Pergantian Hardware">Pergantian Hardware</option>
                                    <option value="Cek Sumber Listrik Stopkontak">Cek Sumber Listrik Stopkontak</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Teknisi</label>
                                <input type="text" name="id_teknis" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="hasil" class="form-select">
                                    <option value="Berhasil">Selesai</option>
                                    <option value="Tidak Berhasil">Pending</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Dokumentasi Sebelum</label>
                                <input type="file" class="form-control">
                                <small class="text-muted">No file chosen</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Dokumentasi Sesudah</label>
                                <input type="file" class="form-control">
                                <small class="text-muted">No file chosen</small>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-custom">Simpan Data Perawatan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection