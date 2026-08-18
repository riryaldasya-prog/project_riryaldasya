<!-- resources/views/maintenances/create.blade.php -->
@extends('layouts.app')

@section('title', 'Input Perawatan')
@section('page-title', 'Input Log Perawatan')

@section('content')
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
@endsection
