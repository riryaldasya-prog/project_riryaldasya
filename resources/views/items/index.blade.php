<!-- resources/views/items/index.blade.php -->
@extends('layouts.app')

@section('title', 'Data Perangkat')
@section('page-title', 'Daftar Inventaris Perangkat')

@section('content')
<div class="table-custom">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Merk</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->merk ?? '-' }}</td>
                    <td>{{ $item->lokasi ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $item->kondisi == 'Baik' ? 'success' : ($item->kondisi == 'Rusak Total' ? 'danger' : 'warning') }}">
                            {{ $item->kondisi }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data perangkat</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
