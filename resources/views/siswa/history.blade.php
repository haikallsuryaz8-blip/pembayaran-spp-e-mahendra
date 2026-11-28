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

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <button type="button" onclick="openPaymentModal()" 
                        class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold px-4 py-3 rounded-2xl shadow-lg shadow-emerald-500/25 transition active:scale-95 flex items-center justify-center space-x-2 text-xs sm:text-sm">
                    <i class="fa-solid fa-qrcode text-base"></i>
                    <span>Bayar SPP Online (QRIS / Bank)</span>
                </button>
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
                @endphp
                <div class="p-3.5 rounded-2xl border transition relative {{ $isLunas ? 'bg-emerald-50/70 border-emerald-200 shadow-sm' : 'bg-slate-50 border-slate-200/70' }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700">{{ $bln }}</span>
                        @if($isLunas)
                            <i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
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
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="fa-solid fa-check-double mr-1.5 text-emerald-500 text-[10px]"></i>
                                    Sah & Terverifikasi
                                </span>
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

<!-- Modal Interaktif: Bayar SPP Online Mandiri (QRIS / Bank) -->
<div id="paymentModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-200 relative transition-all">
        <!-- Close Button -->
        <button onclick="closePaymentModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-2 rounded-full hover:bg-slate-100 transition">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <div class="flex items-center space-x-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900">Pembayaran SPP Mandiri</h3>
                <p class="text-xs text-slate-400">Pilih metode pembayaran non-tunai resmi sekolah</p>
            </div>
        </div>

        <div class="space-y-4">
            <!-- Pilihan Metode -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Kanal Bayar</label>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="selectChannel('qris')" id="btnQris" class="p-3 rounded-xl border-2 border-blue-600 bg-blue-50/50 text-blue-700 font-bold text-xs flex flex-col items-center justify-center transition">
                        <i class="fa-solid fa-qrcode text-xl mb-1 text-blue-600"></i>
                        <span>QRIS (All Payment)</span>
                    </button>
                    <button type="button" onclick="selectChannel('debit')" id="btnDebit" class="p-3 rounded-xl border-2 border-slate-200 text-slate-600 font-bold text-xs flex flex-col items-center justify-center hover:bg-slate-50 transition">
                        <i class="fa-solid fa-credit-card text-xl mb-1 text-slate-500"></i>
                        <span>Kartu Debit (EDC)</span>
                    </button>
                    <button type="button" onclick="selectChannel('kredit')" id="btnKredit" class="p-3 rounded-xl border-2 border-slate-200 text-slate-600 font-bold text-xs flex flex-col items-center justify-center hover:bg-slate-50 transition">
                        <i class="fa-brands fa-cc-visa text-xl mb-1 text-slate-500"></i>
                        <span>Kartu Kredit (EDC)</span>
                    </button>
                </div>
            </div>

            <!-- Box Tampilan QRIS (All Payment) -->
            <div id="qrisSection" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 text-center">
                <div class="inline-block bg-white p-3 rounded-2xl shadow-sm border border-slate-200 mb-3">
                    <!-- SVG QRIS Dummy Standar Indonesia -->
                    <svg class="w-44 h-44 mx-auto" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="100" height="100" fill="white"/>
                        <!-- Top Left Marker -->
                        <rect x="10" y="10" width="24" height="24" stroke="#0f172a" stroke-width="4" fill="none"/>
                        <rect x="17" y="17" width="10" height="10" fill="#0f172a"/>
                        <!-- Top Right Marker -->
                        <rect x="66" y="10" width="24" height="24" stroke="#0f172a" stroke-width="4" fill="none"/>
                        <rect x="73" y="17" width="10" height="10" fill="#0f172a"/>
                        <!-- Bottom Left Marker -->
                        <rect x="10" y="66" width="24" height="24" stroke="#0f172a" stroke-width="4" fill="none"/>
                        <rect x="17" y="73" width="10" height="10" fill="#0f172a"/>
                        <!-- Dummy Data Patterns -->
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
                <div class="text-xs font-bold text-slate-800">QRIS STANDAR NASIONAL (ALL PAYMENT)</div>
                <div class="text-[11px] text-slate-500 font-mono mt-0.5">NMID: ID10293847561 &bull; SMK JAKARTA PUSAT 1</div>
                <p class="text-[11px] text-slate-500 mt-2">Bisa scan dari m-Banking BCA, Mandiri, BRI, BNI, Jago, serta e-Wallet GoPay, OVO, Dana, ShopeePay</p>
            </div>

            <!-- Box Kartu Debit (Gesek Mesin EDC Kasir) -->
            <div id="debitSection" class="hidden bg-slate-900 text-white rounded-2xl p-5 shadow-inner relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold text-emerald-400 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-microchip text-amber-300 text-base"></i>
                        <span>Debit Card / Gesek EDC Kasir</span>
                    </span>
                    <span class="text-xs font-bold text-slate-400">GPN / Mastercard</span>
                </div>
                <div class="bg-slate-800/80 border border-slate-700 rounded-xl p-4 text-left space-y-2">
                    <div class="text-xs text-slate-300">
                        <i class="fa-solid fa-circle-info text-blue-400 mr-1.5"></i>
                        <strong>Prosedur Gesek Kartu Debit:</strong>
                    </div>
                    <ol class="text-[11px] text-slate-400 space-y-1 list-decimal list-inside leading-relaxed">
                        <li>Bawa kartu ATM/Debit (BCA, Mandiri, BRI, BNI, Bank DKI) ke loket Tata Usaha.</li>
                        <li>Petugas akan memasukkan nominal SPP ke mesin EDC Kasir.</li>
                        <li>Gesek/Insert kartu ke terminal EDC dan masukkan PIN kartu Anda dengan aman.</li>
                        <li>Struk transaksi EDC dan Kuitansi SPP resmi langsung diterbitkan kasir.</li>
                    </ol>
                </div>
            </div>

            <!-- Box Kartu Kredit (Gesek / Tap EDC Kasir) -->
            <div id="kreditSection" class="hidden bg-gradient-to-r from-slate-900 to-indigo-950 text-white rounded-2xl p-5 shadow-inner">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold text-sky-400 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-wifi rotate-90 text-sky-300"></i>
                        <span>Contactless / Gesek Kartu Kredit</span>
                    </span>
                    <div class="flex items-center space-x-1.5 text-base">
                        <i class="fa-brands fa-cc-visa text-blue-400"></i>
                        <i class="fa-brands fa-cc-mastercard text-amber-500"></i>
                        <i class="fa-brands fa-cc-jcb text-emerald-400"></i>
                    </div>
                </div>
                <div class="bg-slate-800/80 border border-slate-700 rounded-xl p-4 text-left space-y-2">
                    <div class="text-xs text-slate-300">
                        <i class="fa-solid fa-circle-check text-emerald-400 mr-1.5"></i>
                        <strong>Dukungan Pembayaran Kartu Kredit:</strong>
                    </div>
                    <p class="text-[11px] text-slate-400 leading-relaxed">
                        Menerima seluruh kartu kredit berlogo Visa, MasterCard, dan JCB untuk pembayaran iuran SPP. Biaya administrasi gesek 0% (Gratis ditanggung sekolah).
                    </p>
                </div>
            </div>

            <!-- Rincian Nominal Wajib Bayar -->
            <div class="bg-blue-50/70 border border-blue-200 rounded-2xl p-4 flex items-center justify-between">
                <div>
                    <span class="text-[11px] text-blue-600 font-semibold block">Nominal Tagihan SPP:</span>
                    <span class="text-base font-bold text-slate-900 font-mono">Rp {{ number_format($siswa->spp->nominal, 0, ',', '.') }} / Bulan</span>
                </div>
                <span class="text-xs font-bold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full border border-emerald-200">
                    Bulan {{ $sisaBulanTunggakan > 0 ? 'Tunggakan Aktif' : 'Lunas' }}
                </span>
            </div>

            <!-- Konfirmasi WhatsApp Kasir -->
            <div class="pt-2 text-center">
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Kasir TU SMK Jakarta Pusat 1, saya ' . $siswa->nama . ' (NISN: ' . $siswa->nisn . ') ingin konfirmasi pembayaran SPP sebesar Rp ' . number_format($siswa->spp->nominal, 0, ',', '.')) }}" target="_blank"
                   class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs sm:text-sm shadow-sm transition flex items-center justify-center space-x-2">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>Konfirmasi ke WhatsApp Loket TU</span>
                </a>
                <p class="text-[10px] text-slate-400 mt-2">Pilih QRIS untuk bayar instan dari HP, atau gesek kartu debit/kredit di mesin EDC loket kasir.</p>
            </div>
        </div>
    </div>
</div>

<script>
    function openPaymentModal() {
        document.getElementById('paymentModal').classList.remove('hidden');
    }
    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
    }
    function selectChannel(ch) {
        const qris = document.getElementById('qrisSection');
        const debit = document.getElementById('debitSection');
        const kredit = document.getElementById('kreditSection');
        const btnQ = document.getElementById('btnQris');
        const btnD = document.getElementById('btnDebit');
        const btnK = document.getElementById('btnKredit');

        qris.classList.add('hidden');
        debit.classList.add('hidden');
        kredit.classList.add('hidden');

        btnQ.className = "p-3 rounded-xl border-2 border-slate-200 text-slate-600 font-bold text-xs flex flex-col items-center justify-center hover:bg-slate-50 transition";
        btnD.className = "p-3 rounded-xl border-2 border-slate-200 text-slate-600 font-bold text-xs flex flex-col items-center justify-center hover:bg-slate-50 transition";
        btnK.className = "p-3 rounded-xl border-2 border-slate-200 text-slate-600 font-bold text-xs flex flex-col items-center justify-center hover:bg-slate-50 transition";

        if (ch === 'qris') {
            qris.classList.remove('hidden');
            btnQ.className = "p-3 rounded-xl border-2 border-blue-600 bg-blue-50/50 text-blue-700 font-bold text-xs flex flex-col items-center justify-center transition";
        } else if (ch === 'debit') {
            debit.classList.remove('hidden');
            btnD.className = "p-3 rounded-xl border-2 border-emerald-600 bg-emerald-50/50 text-emerald-700 font-bold text-xs flex flex-col items-center justify-center transition";
        } else if (ch === 'kredit') {
            kredit.classList.remove('hidden');
            btnK.className = "p-3 rounded-xl border-2 border-sky-600 bg-sky-50/50 text-sky-700 font-bold text-xs flex flex-col items-center justify-center transition";
        }
    }
</script>
@endsection
