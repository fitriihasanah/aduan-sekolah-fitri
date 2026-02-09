<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role == 'admin') {
            $pengaduan = Pengaduan::with('user', 'kategori')->latest()->get();
        } else {
            $pengaduan = Pengaduan::where('user_id', $user->id)->with('kategori')->latest()->get();
        }
        
        return view('pengaduan.index', compact('pengaduan'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('pengaduan.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/pengaduan'), $filename);
            $data['foto'] = $filename;
        }

        Pengaduan::create($data);

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil dibuat!');
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with('user', 'kategori', 'tanggapan.user')->findOrFail($id);
        
        // Cek akses
        if (Auth::user()->role != 'admin' && $pengaduan->user_id != Auth::id()) {
            abort(403);
        }
        
        return view('pengaduan.show', compact('pengaduan'));
    }

    public function edit($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        
        // Hanya siswa pemilik yang bisa edit
        if ($pengaduan->user_id != Auth::id()) {
            abort(403);
        }
        
        $kategori = Kategori::all();
        return view('pengaduan.edit', compact('pengaduan', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        
        if ($pengaduan->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($pengaduan->foto && file_exists(public_path('uploads/pengaduan/' . $pengaduan->foto))) {
                unlink(public_path('uploads/pengaduan/' . $pengaduan->foto));
            }
            
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/pengaduan'), $filename);
            $data['foto'] = $filename;
        }

        $pengaduan->update($data);

        return redirect()->route('pengaduan.show', $id)->with('success', 'Pengaduan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        
        if ($pengaduan->user_id != Auth::id() && Auth::user()->role != 'admin') {
            abort(403);
        }

        // Hapus foto
        if ($pengaduan->foto && file_exists(public_path('uploads/pengaduan/' . $pengaduan->foto))) {
            unlink(public_path('uploads/pengaduan/' . $pengaduan->foto));
        }

        $pengaduan->delete();

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil dihapus!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,proses,selesai',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pengaduan berhasil diupdate!');
    }
}