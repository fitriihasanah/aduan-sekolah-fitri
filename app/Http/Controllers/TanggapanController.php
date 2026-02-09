<?php

namespace App\Http\Controllers;

use App\Models\Tanggapan;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TanggapanController extends Controller
{
    public function store(Request $request, $pengaduan_id)
    {
        $request->validate([
            'isi_tanggapan' => 'required|string',
        ]);

        $pengaduan = Pengaduan::findOrFail($pengaduan_id);
        
        // Cek akses
        if (Auth::user()->role != 'admin' && $pengaduan->user_id != Auth::id()) {
            abort(403);
        }

        Tanggapan::create([
            'pengaduan_id' => $pengaduan_id,
            'user_id' => Auth::id(),
            'isi_tanggapan' => $request->isi_tanggapan,
        ]);

        return redirect()->back()->with('success', 'Tanggapan berhasil ditambahkan!');
    }
}