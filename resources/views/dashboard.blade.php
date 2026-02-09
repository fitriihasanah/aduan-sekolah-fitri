@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">Selamat datang, {{ Auth::user()->nama }}!</p>
</div>

<!-- Statistik Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Total Pengaduan</h6>
                        <h2 class="mb-0">{{ $total_pengaduan }}</h2>
                    </div>
                    <i class="bi bi-clipboard-data fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Pending</h6>
                        <h2 class="mb-0">{{ $pending }}</h2>
                    </div>
                    <i class="bi bi-clock-history fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Proses</h6>
                        <h2 class="mb-0">{{ $proses }}</h2>
                    </div>
                    <i class="bi bi-gear fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Selesai</h6>
                        <h2 class="mb-0">{{ $selesai }}</h2>
                    </div>
                    <i class="bi bi-check-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pengaduan Terbaru -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Pengaduan Terbaru</h5>
    </div>
    <div class="card-body">
        @if($pengaduan_terbaru->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            @can('admin')
                            <th>Pelapor</th>
                            @endcan
                            <th>Status</th>
                            <th>Prioritas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengaduan_terbaru as $p)
                        <tr>
                            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ Str::limit($p->judul, 40) }}</td>
                            <td><span class="badge bg-secondary">{{ $p->kategori->nama_kategori }}</span></td>
                            @can('admin')
                            <td>{{ $p->user->nama }}</td>
                            @endcan
                            <td>
                                @if($p->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($p->status == 'proses')
                                    <span class="badge bg-info">Proses</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                @if($p->prioritas == 'tinggi')
                                    <span class="badge bg-danger">Tinggi</span>
                                @elseif($p->prioritas == 'sedang')
                                    <span class="badge bg-warning">Sedang</span>
                                @else
                                    <span class="badge bg-secondary">Rendah</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pengaduan.show', $p->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-muted py-4">Belum ada pengaduan</p>
        @endif
    </div>
</div>
@endsection