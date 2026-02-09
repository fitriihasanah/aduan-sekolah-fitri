@extends('layouts.app')

@section('title', 'Daftar Pengaduan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Daftar Pengaduan</h2>
        <p class="text-muted">Kelola semua pengaduan sarana sekolah</p>
    </div>
    @cannot('admin')
    <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Buat Pengaduan
    </a>
    @endcannot
</div>

<div class="card">
    <div class="card-body">
        @if($pengaduan->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            @can('admin')
                            <th>Pelapor</th>
                            @endcan
                            <th>Status</th>
                            <th>Prioritas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengaduan as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->created_at->format('d/m/Y') }}</td>
                            <td>{{ Str::limit($p->judul, 30) }}</td>
                            <td><span class="badge bg-secondary">{{ $p->kategori->nama_kategori }}</span></td>
                            <td>{{ $p->lokasi }}</td>
                            @can('admin')
                            <td>{{ $p->user->nama }}<br><small class="text-muted">{{ $p->user->kelas }}</small></td>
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
                                <a href="{{ route('pengaduan.show', $p->id) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @cannot('admin')
                                    @if($p->status == 'pending')
                                    <a href="{{ route('pengaduan.edit', $p->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @endif
                                @endcannot
                                @can('admin')
                                <form action="{{ route('pengaduan.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-3">Belum ada pengaduan</p>
                @cannot('admin')
                <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">Buat Pengaduan Pertama</a>
                @endcannot
            </div>
        @endif
    </div>
</div>
@endsection