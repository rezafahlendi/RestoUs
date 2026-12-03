@extends('layouts.app')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <button type="button" onclick="window.print()" class="btn btn-outline-secondary">Cetak Laporan</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Rekapitulasi Laporan Pemesanan</div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Nama Pelanggan</th>
                    <th>Meja</th>
                    <th>Tamu</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $row)
                <tr>
                    <td>{{ $row->reservation_time }}</td>
                    <td>{{ $row->customer->name }}</td>
                    <td>Meja {{ $row->table->table_number }}</td>
                    <td>{{ $row->guest_count }}</td>
                    <td>{{ ucfirst($row->status) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">Tidak ada data untuk periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection