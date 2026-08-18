<!-- resources/views/maintenances/index.blade.php -->
@extends('layouts.app')

@section('title', 'Data Perawatan')
@section('page-title', 'Riwayat Maintenance')

@section('content')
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
@endsection
