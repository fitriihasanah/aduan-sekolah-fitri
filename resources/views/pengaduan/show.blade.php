@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold">Detail Pengaduan</h2>
            <p class="text-muted">Informasi lengkap pengaduan</p>
        </div>
        <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Informasi Pengaduan -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h4 class="fw-bold">{{ $pengaduan->judul }}</h4>
                        <div class="mb-2">
                            <span class="badge bg-secondary">{{ $pengaduan->kategori->nama_kategori }}</span>
                            @if($pengaduan->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($pengaduan->status == 'proses')
                                <span class="badge bg-info">Proses</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                            @if($pengaduan->prioritas == 'tinggi')
                                <span class="badge bg-danger">Prioritas Tinggi</span>
                            @elseif($pengaduan->prioritas == 'sedang')
                                <span class="badge bg-warning">Prioritas Sedang</span>
                            @else
                                <span class="badge bg-secondary">Prioritas Rendah</span>
                            @endif
                        </div>
                    </div>
                    
                    @if(Auth::user()->role == 'siswa' && $pengaduan->user_id == Auth::id() && $pengaduan->status == 'pending')
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('pengaduan.edit', $pengaduan->id) }}">
                                <i class="bi bi-pencil"></i> Edit
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('pengaduan.destroy', $pengaduan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @endif
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Pelapor</small>
                        <p class="mb-0">{{ $pengaduan->user->nama }}</p>
                        <small class="text-muted">{{ $pengaduan->user->kelas }}</small>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Tanggal Lapor</small>
                        <p class="mb-0">{{ $pengaduan->created_at->format('d F Y, H:i') }}</p>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Lokasi</small>
                    <p><i class="bi bi-geo-alt text-danger"></i> {{ $pengaduan->lokasi }}</p>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Deskripsi</small>
                    <p class="text-justify">{{ $pengaduan->deskripsi }}</p>
                </div>

                @if($pengaduan->foto)
                <div class="mb-3">
                    <small class="text-muted d-block mb-2">Foto Bukti</small>
                    <img src="{{ asset('uploads/pengaduan/' . $pengaduan->foto) }}" alt="Foto Pengaduan" class="img-fluid rounded" style="max-width: 100%;"></div>
                @endif
                </div>
            </div>

        
        <!-- Tanggapan -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-chat-dots"></i> Tanggapan ({{ $pengaduan->tanggapan->count() }})</h5>
        </div>
        <div class="card-body">
            @forelse($pengaduan->tanggapan as $tanggapan)
            <div class="d-flex mb-3 pb-3 border-bottom">
                <div class="flex-shrink-0">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        {{ substr($tanggapan->user->nama, 0, 1) }}
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-0">{{ $tanggapan->user->nama }}
                            @if($tanggapan->user->role == 'admin')
                            <span class="badge bg-danger badge-sm">Admin</span>
                            @endif
                        </h6>
                        <small class="text-muted">{{ $tanggapan->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="mb-0 mt-2">{{ $tanggapan->isi_tanggapan }}</p>
                </div>
            </div>
            @empty
            <p class="text-center text-muted py-3">Belum ada tanggapan</p>
            @endforelse

            <!-- Form Tambah Tanggapan -->
            <form action="{{ route('tanggapan.store', $pengaduan->id) }}" method="POST" class="mt-3">
                @csrf
                <div class="mb-3">
                    <textarea name="isi_tanggapan" class="form-control" rows="3" placeholder="Tulis tanggapan..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send"></i> Kirim Tanggapan
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Sidebar -->
<div class="col-md-4">
    @can('admin')
    <!-- Update Status (Admin Only) -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="bi bi-gear"></i> Kelola Status</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('pengaduan.status', $pengaduan->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Status Pengaduan</label>
                    <select name="status" class="form-select" required>
                        <option value="pending" {{ $pengaduan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="proses" {{ $pengaduan->status == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-circle"></i> Update Status
                </button>
            </form>
        </div>
    </div>
    @endcan

    <!-- Informasi Tambahan -->
    <div class="card">
        <div class="card-header bg-white">
            <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h6>
        </div>
        <div class="card-body">
            <div class="mb-2">
                <small class="text-muted">ID Pengaduan</small>
                <p class="mb-0 fw-bold">#{{ str_pad($pengaduan->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <hr>
            <div class="mb-2">
                <small class="text-muted">Terakhir Diupdate</small>
                <p class="mb-0">{{ $pengaduan->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>