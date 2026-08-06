<!-- resources/views/items/create.blade.php -->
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
                <a href="{{ route('items.create') }}" class="nav-link active">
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

        <div class="col-md-10 main-content">
            <h2 class="mb-4">Tambah Unit Perangkat</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('items.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ID Perangkat</label>
                                <input type="text" name="kode_barang" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Perangkat</label>
                                <input type="text" name="nama_barang" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Merk Perangkat</label>
                                <input type="text" name="merk" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Spesifikasi</label>
                                <textarea name="spesifikasi" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lokasi Perangkat</label>
                                <input type="text" name="lokasi" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="id_kategori" class="form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id_kategori }}">{{ $category->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kondisi Perangkat</label>
                                <select name="kondisi" class="form-select" required>
                                    <option value="Baik">Baik</option>
                                    <option value="Perlu Perbaikan Ringan">Perlu Perbaikan Ringan</option>
                                    <option value="Rusak Total">Rusak Total</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-custom">Simpan Data Perangkat</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection