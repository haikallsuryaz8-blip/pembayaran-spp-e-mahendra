<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaPortalController extends Controller
{
    public function history()
    {
        $siswa = Auth::guard('siswa')->user()->load(['kelas', 'spp']);

        $historyPembayaran = Pembayaran::with('petugas')
            ->where('nisn', $siswa->nisn)
            ->orderBy('tgl_bayar', 'desc')
            ->get();

        $bulanList = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        // Ambil data pembayaran berdasarkan bulan
        $pembayaranPerBulan = Pembayaran::where('nisn', $siswa->nisn)
            ->get()
            ->keyBy('bulan_dibayar');

        $bulanTerbayar = $pembayaranPerBulan->keys()->toArray();

        // Kalkulasi Statistik Finansial Siswa
        $nominalSpp = $siswa->spp->nominal ?? 0;
        $totalBulanLunas = count($bulanTerbayar);
        $totalTerbayar = $totalBulanLunas * $nominalSpp;
        $sisaBulanTunggakan = 12 - $totalBulanLunas;
        $totalSisaTunggakan = $sisaBulanTunggakan * $nominalSpp;

        return view('siswa.history', compact(
            'siswa',
            'historyPembayaran',
            'bulanList',
            'pembayaranPerBulan',
            'bulanTerbayar',
            'totalBulanLunas',
            'totalTerbayar',
            'sisaBulanTunggakan',
            'totalSisaTunggakan'
        ));
    }

    public function bayar(Request $request)
    {
        $siswa = Auth::guard('siswa')->user()->load(['spp', 'kelas']);

        $request->validate([
            'bulan_dibayar' => 'required|string',
            'metode_pembayaran' => 'required|string|in:QRIS,Tunai',
        ]);

        $tahunDibayar = (string) ($siswa->spp->tahun ?? date('Y'));
        $nisn = (string) $siswa->nisn;

        // Cek apakah bulan tersebut sudah pernah dibayar
        $sudahBayar = Pembayaran::where('nisn', $nisn)
            ->where('bulan_dibayar', (string) $request->bulan_dibayar)
            ->where('tahun_dibayar', $tahunDibayar)
            ->exists();

        if ($sudahBayar) {
            return back()->with('error', "SPP bulan {$request->bulan_dibayar} {$tahunDibayar} sudah lunas terbayar!");
        }

        // Cari atau fallback id petugas penerima (admin/petugas TU default)
        $petugas = Petugas::orderBy('id_petugas', 'asc')->first();
        $idPetugas = $petugas ? $petugas->id_petugas : 1;

        $metode = $request->metode_pembayaran;
        $ref = ($metode === 'QRIS') 
            ? 'QRIS-' . strtoupper(substr(md5(time() . rand(100, 999)), 0, 10))
            : 'CASH-' . date('YmdHis');

        Pembayaran::create([
            'id_petugas' => $idPetugas,
            'nisn' => $nisn,
            'tgl_bayar' => date('Y-m-d'),
            'bulan_dibayar' => (string) $request->bulan_dibayar,
            'tahun_dibayar' => $tahunDibayar,
            'id_spp' => $siswa->id_spp,
            'jumlah_bayar' => $siswa->spp->nominal,
            'metode_pembayaran' => $metode,
            'nomor_referensi' => $ref,
        ]);

        return back()->with('success', "Pembayaran SPP bulan {$request->bulan_dibayar} sebesar Rp " . number_format($siswa->spp->nominal, 0, ',', '.') . " berhasil dicatat ke sistem database!");
    }
}
