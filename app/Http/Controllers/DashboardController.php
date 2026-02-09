<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role == 'admin') {
            $data = [
                'total_pengaduan' => Pengaduan::count(),
                'pending' => Pengaduan::where('status', 'pending')->count(),
                'proses' => Pengaduan::where('status', 'proses')->count(),
                'selesai' => Pengaduan::where('status', 'selesai')->count(),
                'pengaduan_terbaru' => Pengaduan::with('user', 'kategori')->latest()->take(5)->get(),
            ];
        } else {
            $data = [
                'total_pengaduan' => Pengaduan::where('user_id', $user->id)->count(),
                'pending' => Pengaduan::where('user_id', $user->id)->where('status', 'pending')->count(),
                'proses' => Pengaduan::where('user_id', $user->id)->where('status', 'proses')->count(),
                'selesai' => Pengaduan::where('user_id', $user->id)->where('status', 'selesai')->count(),
                'pengaduan_terbaru' => Pengaduan::where('user_id', $user->id)->with('kategori')->latest()->take(5)->get(),
            ];
        }
        
        return view('dashboard', $data);
    }
}