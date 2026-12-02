@extends('layouts.app')

@section('title', 'Portal Riwayat Pembayaran SPP')

@section('content')
<div class="space-y-6">

    <!-- Header Profil Siswa -->
    <div class="bg-gradient-to-r from-indigo-700 via-indigo-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-start space-x-4">
                <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-3xl text-indigo-300 shadow-inner flex-shrink-0">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div>
                    <span class="inline-block bg-indigo-500/40 text-indigo-200 border border-indigo-400/30 px-3 py-0.5 rounded-full text-xs font-semibold tracking-wider uppercase mb-1">
                        Portal Siswa Resmi
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold">{{ $siswa->nama }}</h1>
                    <p class="text-indigo-200 text-xs sm:text-sm mt-1 flex flex-wrap gap-x-4 gap-y-1">
                        <span><i class="fa-solid fa-id-card mr-1 text-indigo-400"></i> NISN: <strong>{{ $siswa->nisn }}</strong></span>
                        <span><i class="fa-solid fa-hashtag mr-1 text-indigo-400"></i> NIS: <strong>{{ $siswa->nis }}</strong></span>
                        <span><i class="fa-solid fa-school mr-1 text-indigo-400"></i> Kelas: <strong>{{ $siswa->kelas->nama_kelas }} ({{ $siswa->kelas->kompetensi_keahlian }})</strong></span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3.5 border border-white/20 text-left md:text-right flex-shrink-0">
                    <span class="text-[11px] text-indigo-200 block font-medium">Tahun Ajaran</span>
                    <span class="text-lg font-bold text-white block mt-0.5">Tahun {{ $siswa->spp->tahun }}</span>
                    <span class="text-[10px] text-indigo-300 block">SMK JAKARTA PUSAT 1</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 3 Metric Cards Finansial SPP -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <!-- Tarif SPP Per Bulan -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tarif Wajib SPP</p>
                <h3 class="text-xl font-bold text-slate-800 mt-1">Rp {{ number_format($siswa->spp->nominal, 0, ',', '.') }}</h3>
                <span class="text-xs text-indigo-600 font-medium">Per Bulan</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <!-- Total Terbayar -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Sudah Dibayar</p>
                <h3 class="text-xl font-bold text-emerald-600 mt-1">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</h3>
                <span class="text-xs text-emerald-700 font-medium bg-emerald-50 px-2 py-0.5 rounded-full">
                    {{ $totalBulanLunas }} dari 12 Bulan Lunas
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <!-- Sisa Tunggakan -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Sisa Tagihan SPP</p>
                <h3 class="text-xl font-bold text-rose-600 mt-1">Rp {{ number_format($totalSisaTunggakan, 0, ',', '.') }}</h3>
                <span class="text-xs text-rose-700 font-medium bg-rose-50 px-2 py-0.5 rounded-full">
                    {{ $sisaBulanTunggakan }} Bulan Belum Dibayar
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
        </div>
    </div>

    <!-- Status 12 Bulan Visual Matrix -->
    <div id="matriksBulan" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Matriks Status Pembayaran 12 Bulan</h3>
                <p class="text-xs text-slate-400">Pantau status pelunasan iuran SPP Anda dari bulan Januari hingga Desember</p>
            </div>
            <span class="text-xs bg-slate-100 text-slate-600 px-3 py-1 rounded-full font-semibold">
                Tahun {{ $siswa->spp->tahun }}
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3.5">
            @foreach($bulanList as $bln)
                @php 
                    $isLunas = in_array($bln, $bulanTerbayar);
                    $dataBayar = $pembayaranPerBulan[$bln] ?? null;
                    $isPending = $dataBayar && $dataBayar->status === 'pending';
                    $isDisabled = $isLunas || $isPending;
                @endphp
                <div onclick="if(!{{ $isDisabled ? 'true' : 'false' }}) openPaymentModal('{{ $bln }}')" class="p-3.5 rounded-2xl border transition relative {{ $isLunas ? 'bg-emerald-50/70 border-emerald-200 shadow-sm' : ($isPending ? 'bg-amber-50/70 border-amber-200 shadow-sm' : 'bg-slate-50 border-slate-200/70 hover:border-blue-400 hover:bg-blue-50/50 cursor-pointer hover:scale-105') }}" title="{{ $isLunas ? 'Bulan ' . $bln . ' sudah lunas' : ($isPending ? 'Menunggu validasi Admin/Petugas TU' : 'Klik untuk bayar SPP bulan ' . $bln) }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700">{{ $bln }}</span>
                        @if($isLunas)
                            <i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
                        @elseif($isPending)
                            <i class="fa-solid fa-hourglass-half text-amber-500 text-xs"></i>
                        @else
                            <i class="fa-regular fa-clock text-slate-300 text-xs"></i>
                        @endif
                    </div>

                    <div class="mt-3">
                        @if($isLunas)
                            <span class="inline-block text-[10px] font-bold text-emerald-800 bg-emerald-100/90 px-2 py-0.5 rounded-full">
                                LUNAS
                            </span>
                            <div class="text-[10px] text-slate-400 mt-1.5">
                                {{ date('d/m/Y', strtotime($dataBayar->tgl_bayar)) }}
                            </div>
                        @elseif($isPending)
                            <span class="inline-block text-[10px] font-bold text-amber-800 bg-amber-100/90 px-2 py-0.5 rounded-full">
                                MENUNGGU APPROVE
                            </span>
                            <div class="text-[10px] text-amber-600 mt-1.5">
                                Sedang diverifikasi TU
                            </div>
                        @else
                            <span class="inline-block text-[10px] font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-100">
                                BELUM DIBAYAR
                            </span>
                            <div class="text-[10px] text-slate-400 mt-1.5">
                                Tagihan Aktif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Tabel Riwayat Pembayaran (Read-Only Tanpa Tombol Cetak) -->
    <div id="tabelRiwayat" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Riwayat Transaksi Pembayaran</h3>
                <p class="text-xs text-slate-400">Daftar pembayaran resmi yang telah diverifikasi dan diterima oleh loket TU</p>
            </div>
            <div class="text-xs text-slate-500 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-xl flex items-center space-x-1.5">
                <i class="fa-solid fa-circle-info text-indigo-500"></i>
                <span>Kuitansi fisik resmi dapat diminta langsung ke Petugas TU</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-xs text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4 font-semibold">No</th>
                        <th class="py-3 px-4 font-semibold">Tanggal Bayar</th>
                        <th class="py-3 px-4 font-semibold">Bulan & Tahun SPP</th>
                        <th class="py-3 px-4 font-semibold">Nominal Pembayaran</th>
                        <th class="py-3 px-4 font-semibold">Petugas Penerima</th>
                        <th class="py-3 px-4 font-semibold text-right">Status Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($historyPembayaran as $idx => $h)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 text-xs text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 font-medium">
                                <i class="fa-regular fa-calendar mr-1.5 text-slate-400"></i>
                                {{ date('d F Y', strtotime($h->tgl_bayar)) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                                    {{ $h->bulan_dibayar }} {{ $h->tahun_dibayar }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-emerald-600">
                                Rp {{ number_format($h->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                <i class="fa-solid fa-user-check text-indigo-400 mr-1.5"></i>
                                {{ $h->petugas->nama_petugas ?? 'Petugas TU' }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                @if($h->status === 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="fa-solid fa-hourglass-half mr-1.5 text-amber-500 text-[10px]"></i>
                                        Menunggu Validasi TU
                                    </span>
                                @elseif($h->status === 'rejected')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="fa-solid fa-circle-xmark mr-1.5 text-rose-500 text-[10px]"></i>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-check-double mr-1.5 text-emerald-500 text-[10px]"></i>
                                        Sah & Terverifikasi
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400 text-sm">
                                <i class="fa-solid fa-inbox text-4xl mb-2 block text-slate-300"></i>
                                Belum ada riwayat transaksi pembayaran SPP yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Catatan Edukatif untuk Siswa / Wali Murid -->
    <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-5 text-amber-900 flex items-start space-x-3.5">
        <i class="fa-solid fa-circle-exclamation text-amber-500 text-lg mt-0.5 flex-shrink-0"></i>
        <div class="text-xs leading-relaxed">
            <h4 class="font-bold text-sm text-amber-950 mb-0.5">Informasi Pembayaran SPP SMK Jakarta Pusat 1:</h4>
            <p>
                Pembayaran SPP wajib diselesaikan paling lambat tanggal 10 setiap bulannya. Pembayaran dapat dilakukan langsung secara mandiri menggunakan <strong>QRIS Semua Bank/E-Wallet</strong> atau transfer rekening sekolah. Slip kuitansi cetak fisik bertanda tangan kasir dapat diambil di loket Tata Usaha (TU).
            </p>
        </div>
    </div>

</div>

<!-- Modal Interaktif: Pembayaran SPP Siswa (Pilih Bulan + Metode QRIS/Tunai) -->
<div id="paymentModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 relative transition-all text-center">
        <!-- Close Button -->
        <button onclick="closePaymentModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-2 rounded-full hover:bg-slate-100 transition">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mx-auto mb-2.5">
            <i class="fa-solid fa-wallet"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-900">Pembayaran SPP Siswa</h3>
        <p class="text-xs text-slate-500 mb-4">Pilih bulan tagihan yang ingin dibayar:</p>

        <!-- Form Pemilihan Bulan & Metode Pembayaran -->
        <form action="{{ route('siswa.bayar') }}" method="POST" id="formSiswaBayar">
            @csrf
            
            <!-- Pilihan Bulan yang Belum Dibayar -->
            <div class="text-left mb-4">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    <i class="fa-solid fa-calendar-check text-blue-600 mr-1"></i> Pilih Bulan Tagihan:
                </label>
                <select name="bulan_dibayar" id="selectBulanBayar" onchange="updateSelectedMonth(this.value)" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm font-semibold text-slate-800 bg-white">
                    @php $hasUnpaid = false; @endphp
                    @foreach($bulanList as $bln)
                        @if(!in_array($bln, $bulanTerbayar))
                            @php $hasUnpaid = true; @endphp
                            <option value="{{ $bln }}">Bulan {{ $bln }} (Rp {{ number_format($siswa->spp->nominal, 0, ',', '.') }})</option>
                        @endif
                    @endforeach
                    @if(!$hasUnpaid)
                        <option value="" disabled selected>Selamat, Seluruh 12 Bulan Telah Lunas!</option>
                    @endif
                </select>
            </div>

            <!-- Input Hidden untuk Metode Pembayaran -->
            <input type="hidden" name="metode_pembayaran" id="inputMetodePembayaran" value="QRIS">

            <!-- Tab Pilihan Metode Pembayaran -->
            <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-100 rounded-2xl mb-4">
                <button type="button" id="tabQrisBtn" onclick="switchPaymentMethod('qris')" class="py-2 px-3 rounded-xl font-bold text-xs transition bg-white text-blue-600 shadow-sm flex items-center justify-center space-x-1.5">
                    <i class="fa-solid fa-qrcode"></i>
                    <span>QRIS Instant</span>
                </button>
                <button type="button" id="tabTunaiBtn" onclick="switchPaymentMethod('tunai')" class="py-2 px-3 rounded-xl font-bold text-xs transition text-slate-600 hover:text-slate-900 flex items-center justify-center space-x-1.5">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    <span>Tunai di Loket TU</span>
                </button>
            </div>

            <!-- 1. KONTEN METODE QRIS -->
            <div id="methodQris" class="space-y-3.5">
                <!-- Box QRIS All-Payment -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-3.5">
                    <div class="inline-block bg-white p-2.5 rounded-2xl shadow-sm border border-slate-200 mb-1.5">
                        <!-- SVG QRIS Standar Indonesia -->
                        <svg class="w-40 h-40 mx-auto" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100" height="100" fill="white"/>
                            <rect x="10" y="10" width="24" height="24" stroke="#0f172a" stroke-width="4" fill="none"/>
                            <rect x="17" y="17" width="10" height="10" fill="#0f172a"/>
                            <rect x="66" y="10" width="24" height="24" stroke="#0f172a" stroke-width="4" fill="none"/>
                            <rect x="73" y="17" width="10" height="10" fill="#0f172a"/>
                            <rect x="10" y="66" width="24" height="24" stroke="#0f172a" stroke-width="4" fill="none"/>
                            <rect x="17" y="73" width="10" height="10" fill="#0f172a"/>
                            <rect x="42" y="12" width="6" height="6" fill="#0f172a"/>
                            <rect x="52" y="12" width="6" height="12" fill="#0f172a"/>
                            <rect x="42" y="26" width="16" height="6" fill="#0f172a"/>
                            <rect x="12" y="42" width="12" height="6" fill="#0f172a"/>
                            <rect x="28" y="42" width="6" height="16" fill="#0f172a"/>
                            <rect x="42" y="42" width="16" height="16" fill="#2563eb"/>
                            <rect x="66" y="42" width="10" height="8" fill="#0f172a"/>
                            <rect x="80" y="42" width="8" height="14" fill="#0f172a"/>
                            <rect x="42" y="66" width="8" height="22" fill="#0f172a"/>
                            <rect x="56" y="66" width="14" height="6" fill="#0f172a"/>
                            <rect x="76" y="66" width="12" height="12" fill="#0f172a"/>
                            <rect x="56" y="78" width="8" height="10" fill="#0f172a"/>
                            <rect x="70" y="84" width="18" height="6" fill="#0f172a"/>
                        </svg>
                    </div>
                    <div class="text-xs font-bold text-slate-800">QRIS RESMI SMK JAKARTA PUSAT 1</div>
                    <div class="text-[10px] text-slate-400 font-mono">NMID: ID10293847561 &bull; ALL PAYMENT</div>
                </div>

                <!-- Petunjuk Alur QRIS -->
                <div class="bg-blue-50/70 border border-blue-200 rounded-2xl p-3 text-left text-xs text-slate-600 space-y-1">
                    <div class="font-bold text-slate-800 flex items-center justify-between">
                        <span class="text-blue-700 font-bold">Bayar Bulan: <strong id="labelBulanQris" class="underline text-slate-900 font-extrabold">-</strong></span>
                        <span class="font-mono text-emerald-700 font-bold">Rp {{ number_format($siswa->spp->nominal, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Scan QRIS melalui m-Banking/E-Wallet, lalu kirim bukti transfer ke WhatsApp Petugas TU.</p>
                </div>

                <div class="pt-1">
                    <!-- Tombol Aksi: Catat Pembayaran & Buka WhatsApp Otomatis -->
                    <button type="button" onclick="prosesBayarDanKirimWa('QRIS')"
                       class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-2xl text-xs shadow-md transition flex items-center justify-center space-x-2">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>Selesaikan & Kirim Bukti ke WhatsApp TU</span>
                    </button>
                </div>
            </div>

            <!-- 2. KONTEN METODE TUNAI -->
            <div id="methodTunai" class="hidden space-y-3.5 text-left">
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-3.5 text-amber-950">
                    <div class="flex items-center space-x-2.5 mb-1.5">
                        <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs uppercase tracking-wider">Loket Tata Usaha (TU)</h4>
                            <p class="text-[11px] text-amber-700">Gedung Utama Lt. 1 &bull; Jam 07.00 - 15.30 WIB</p>
                        </div>
                    </div>
                    <p class="text-xs leading-relaxed text-amber-900">
                        Silakan langsung datang ke loket TU untuk menyetorkan uang tunai <strong>Bulan <span id="labelBulanTunai" class="font-bold text-slate-900">-</span></strong>. Petugas kasir akan memverifikasi dan mencetak bukti kuitansi resminya.
                    </p>
                </div>

                <div class="pt-1">
                    <!-- Tombol Aksi: Catat Setoran Tunai & Buka WhatsApp Otomatis -->
                    <button type="button" onclick="prosesBayarDanKirimWa('Tunai')"
                       class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 px-4 rounded-2xl text-xs shadow-md transition flex items-center justify-center space-x-2">
                        <i class="fa-brands fa-whatsapp text-lg text-emerald-400"></i>
                        <span>Konfirmasi Setoran ke Kasir TU via WhatsApp</span>
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>

<script>
    const siswaNama = {!! json_encode(html_entity_decode($siswa->nama, ENT_QUOTES, 'UTF-8')) !!};
    const siswaNisn = {!! json_encode($siswa->nisn) !!};
    const siswaKelas = {!! json_encode($siswa->kelas->nama_kelas) !!};
    const nominalSpp = {!! json_encode(number_format($siswa->spp->nominal, 0, ',', '.')) !!};

    function updateSelectedMonth(bln) {
        if (!bln) return;
        document.getElementById('labelBulanQris').innerText = bln;
        document.getElementById('labelBulanTunai').innerText = bln;
    }

    function prosesBayarDanKirimWa(metode) {
        const select = document.getElementById('selectBulanBayar');
        const bln = select.value;
        if (!bln) {
            alert('Silakan pilih bulan yang ingin dibayar terlebih dahulu!');
            return;
        }

        document.getElementById('inputMetodePembayaran').value = metode;

        let waText = '';
        if (metode === 'QRIS') {
            waText = `Halo Kasir TU SMK Jakarta Pusat 1, saya ${siswaNama} (NISN: ${siswaNisn}, Kelas: ${siswaKelas}) sudah menyelesaikan pembayaran SPP Bulan ${bln} sebesar Rp ${nominalSpp} via QRIS. Berikut saya lampirkan bukti transfernya, mohon dibantu konfirmasi ya Pak/Bu 🙏`;
        } else {
            waText = `Halo Kasir TU SMK Jakarta Pusat 1, saya ${siswaNama} (NISN: ${siswaNisn}, Kelas: ${siswaKelas}) konfirmasi melakukan pembayaran SPP Tunai untuk Bulan ${bln} sebesar Rp ${nominalSpp} di loket TU hari ini. Terima kasih 🙏`;
        }

        const waUrl = `https://wa.me/6289513075182?text=${encodeURIComponent(waText)}`;

        // 1. Buka link WhatsApp staf TU di tab baru
        window.open(waUrl, '_blank');

        // 2. Submit form untuk catat ke database & otomatis refresh halaman siswa jadi lunas
        document.getElementById('formSiswaBayar').submit();
    }

    function openPaymentModal(selectedBln = null) {
        const modal = document.getElementById('paymentModal');
        modal.classList.remove('hidden');

        const select = document.getElementById('selectBulanBayar');
        if (selectedBln && select) {
            select.value = selectedBln;
        }
        updateSelectedMonth(select.value);

        if (typeof confetti === 'function') {
            confetti({
                particleCount: 50,
                spread: 60,
                origin: { y: 0.7 }
            });
        }
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
    }

    function switchPaymentMethod(method) {
        const qrisBox = document.getElementById('methodQris');
        const tunaiBox = document.getElementById('methodTunai');
        const tabQris = document.getElementById('tabQrisBtn');
        const tabTunai = document.getElementById('tabTunaiBtn');
        const inputMetode = document.getElementById('inputMetodePembayaran');

        if (method === 'qris') {
            inputMetode.value = 'QRIS';
            qrisBox.classList.remove('hidden');
            tunaiBox.classList.add('hidden');
            tabQris.className = 'py-2 px-3 rounded-xl font-bold text-xs transition bg-white text-blue-600 shadow-sm flex items-center justify-center space-x-1.5';
            tabTunai.className = 'py-2 px-3 rounded-xl font-bold text-xs transition text-slate-600 hover:text-slate-900 flex items-center justify-center space-x-1.5';
        } else {
            inputMetode.value = 'Tunai';
            qrisBox.classList.add('hidden');
            tunaiBox.classList.remove('hidden');
            tabTunai.className = 'py-2 px-3 rounded-xl font-bold text-xs transition bg-white text-blue-600 shadow-sm flex items-center justify-center space-x-1.5';
            tabQris.className = 'py-2 px-3 rounded-xl font-bold text-xs transition text-slate-600 hover:text-slate-900 flex items-center justify-center space-x-1.5';
        }
    }

    // Inisialisasi awal saat halaman termuat
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('selectBulanBayar');
        if (select && select.value) {
            updateSelectedMonth(select.value);
        }
    });
</script>
@endsection
