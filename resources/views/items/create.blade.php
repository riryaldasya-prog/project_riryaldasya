<!-- resources/views/items/create.blade.php -->
@extends('layouts.app')

@section('title', 'Input Perangkat')
@section('page-title', 'Tambah Unit Perangkat')

@section('content')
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
@endsection
