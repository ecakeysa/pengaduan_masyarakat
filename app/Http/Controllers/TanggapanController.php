<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TanggapanController extends Controller
{
    // Menampilkan semua pengaduan yang masuk (untuk Petugas/Admin)
    public function index()
    {
        $pengaduans = Pengaduan::with('user')->orderBy('tg_pengaduan', 'desc')->get();
        return view('tanggapan.index', compact('pengaduans'));
    }

    // Menyimpan tanggapan dan mengubah status pengaduan
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'pengaduan_id' => 'required|exists:pengaduans,id',
            'isi_tanggapan' => 'required|string|min:5',
        ]);

        // 2. Simpan Data ke Tabel Tanggapans
        \App\Models\Tanggapan::create([
            'pengaduan_id' => $request->pengaduan_id,
            'tg_tanggapan' => now(), // Mengisi kolom dateTime tg_tanggapan
            'isi_tanggapan' => $request->isi_tanggapan,
            'user_id' => auth()->id(), // ID Petugas/Admin yang login
        ]);

        // 3. Update Status Pengaduan menjadi 'selesai'
        $pengaduan = \App\Models\Pengaduan::find($request->pengaduan_id);
        $pengaduan->update([
            'status' => 'selesai'
        ]);

        // 4. Redirect kembali ke halaman daftar verifikasi dengan pesan sukses
        return redirect()->route('tanggapan.index')->with('success', 'Tanggapan berhasil dikirim dan laporan telah selesai.');
    }
    public function show($id)
    {
        // Cari pengaduan berdasarkan ID, sekalian ambil data user pelapornya
        $pengaduan = \App\Models\Pengaduan::with('user')->findOrFail($id);

        // Tampilkan halaman detail/balas (kita akan buat file view-nya setelah ini)
        return view('tanggapan.show', compact('pengaduan'));
    }
}