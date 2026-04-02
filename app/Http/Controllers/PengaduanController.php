<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    public function index()
    {
        // Mengambil pengaduan milik user yang sedang login, diurutkan dari yang terbaru
        $pengaduans = \App\Models\Pengaduan::where('user_id', auth()->id())
            ->orderBy('tg_pengaduan', 'desc')
            ->get();

        return view('dashboard', compact('pengaduans'));
    }
    public function store(Request $request)
    {
        try {
            $request->validate([
                'isi_laporan' => 'required|string|max:1000',
                'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $nama_foto = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('assets/pengaduan'), $nama_foto);
            Pengaduan::create([
                'tg_pengaduan' => now(),
                'isi_laporan' => $request->isi_laporan,
                'foto' => $nama_foto,
                'status' => '0',
                'user_id' => Auth::id(),
            ]);

            return redirect()->back()->with('success', 'Laporan berhasil dikirim!');

        } catch (\Exception $e) {
            // Ini akan menampilkan pesan error database langsung di layar jika gagal
            return dd($e->getMessage());
        }
    }
}