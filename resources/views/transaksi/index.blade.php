@extends('layouts.app')

@section('title', 'Entri Pembayaran SPP')

@section('content')

<div class="page-toolbar">
    <div>
        <h1 class="page-title">Entri Pembayaran SPP</h1>
        <p class="page-subtitle">Pelayanan loket kasir tata usaha &bull; SMK JAKARTA PUSAT 1</p>
    </div>
    @if($siswa)
        <div>
            <a href="{{ route('transaksi.kartu_spp', $siswa->nisn) }}" target="_blank" class="btn-modern btn-modern-secondary">
                <i class="bi bi-printer"></i>
                <span>Cetak Kartu SPP 12 Bulan</span>
            </a>
        </div>
    @endif
</div>

@if(session('last_pembayaran_id'))
    @php
        $last = session('last_pembayaran');
        $hpNo = $last && $last->siswa ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $last->siswa->no_telp)) : '';
        $pesanWa = '';
        if ($last) {
            $pesanWa = rawurlencode(
                "Yth. Orang Tua/Wali Siswa SMK JAKARTA PUSAT 1,\n\n" .
                "Kami konfirmasikan pembayaran SPP telah BERHASIL diterima dengan rincian sbb:\n" .
                "• No. Kuitansi : SPP/" . date('Y', strtotime($last->tgl_bayar)) . "/" . str_pad($last->id_pembayaran, 5, '0', STR_PAD_LEFT) . "\n" .
                "• Nama Siswa : " . ($last->siswa->nama ?? '-') . " (" . $last->nisn . ")\n" .
                "• Kelas : " . ($last->siswa->kelas->nama_kelas ?? '-') . "\n" .
                "• Periode SPP : " . $last->bulan_dibayar . " " . $last->tahun_dibayar . "\n" .
                "• Metode Bayar : " . ($last->metode_pembayaran ?: 'Tunai') . "\n" .
                "• No. Referensi : " . ($last->nomor_referensi ?: '-') . "\n" .
                "• Nominal : Rp " . number_format($last->jumlah_bayar, 0, ',', '.') . " (LUNAS)\n\n" .
                "Lihat & Unduh Kuitansi Digital:\n" .
                url('/transaksi/cetak/' . $last->id_pembayaran) . "\n\n" .
                "Terima kasih atas partisipasi Anda dalam mendukung kelancaran pendidikan putra/putri di SMK Jakarta Pusat 1.\n" .
                "— Tata Usaha SMK Jakarta Pusat 1"
            );
        }
    @endphp
    <div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center mb-4 py-3 px-4 rounded-3 border-0 shadow-sm gap-3" style="background-color: #ecfdf5; color: #065f46;">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill fs-4 text-success"></i>
            <div>
                <strong>Pembayaran Berhasil Divalidasi!</strong> Kuitansi kasir #SPP-{{ session('last_pembayaran_id') }} telah diterbitkan ke sistem.
                <div class="small text-muted mt-0.5">Metode: <strong>{{ $last->metode_pembayaran ?? 'Tunai' }}</strong> | Ref: <code class="text-dark">{{ $last->nomor_referensi ?? '-' }}</code></div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($hpNo)
                <a href="https://api.whatsapp.com/send?phone={{ $hpNo }}&text={{ $pesanWa }}" target="_blank" class="btn btn-success btn-sm px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 shadow-sm" style="background-color: #25D366; border: none;">
                    <i class="bi bi-whatsapp fs-6"></i>
                    <span>Kirim Kuitansi ke WA Wali</span>
                </a>
            @else
                <a href="https://api.whatsapp.com/send?text={{ $pesanWa }}" target="_blank" class="btn btn-success btn-sm px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 shadow-sm" style="background-color: #25D366; border: none;">
                    <i class="bi bi-whatsapp fs-6"></i>
                    <span>Share Kuitansi WA</span>
                </a>
            @endif
            <a href="{{ route('transaksi.cetak', session('last_pembayaran_id')) }}" target="_blank" class="btn-modern btn-modern-primary py-1.5 px-3">
                <i class="bi bi-printer"></i>
                <span>Cetak Kuitansi</span>
            </a>
        </div>
    </div>
@endif

<!-- Pencarian Siswa (Modern Search Card) -->
<div class="dribbble-card mb-4">
    <div class="card-body-clean py-3">
        <form action="{{ route('transaksi.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-9">
                <div class="position-relative">
                    <input type="text" name="nisn" value="{{ request('nisn') }}" required class="form-control-modern w-100 font-monospace" placeholder="Ketik nomor NISN (10 Digit) atau NIS siswa (Contoh: 0108879256 atau 12460)..." autofocus>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <button type="submit" class="btn-modern btn-modern-primary w-100 justify-content-center">
                    <i class="bi bi-search"></i>
                    <span>Cari Data Siswa</span>
                </button>
            </div>
        </form>
    </div>
</div>

@if(request()->filled('nisn') && !$siswa)
    <div class="dribbble-card text-center py-5">
        <div class="text-danger mb-2"><i class="bi bi-exclamation-circle fs-1"></i></div>
        <div class="fw-bold fs-6 text-dark">Data Siswa Tidak Ditemukan</div>
        <p class="text-muted small mt-1">Nomor identitas "{{ request('nisn') }}" belum terdaftar di database SMK Jakarta Pusat 1.</p>
    </div>
@endif

@if($siswa)
<div class="row g-4">
    <!-- Info Siswa & Matriks -->
    <div class="col-12 col-lg-5">
        
        <div class="dribbble-card mb-4">
            <div class="card-header-clean">
                <h2 class="card-header-title">
                    <i class="bi bi-person text-primary"></i>
                    <span>Informasi Siswa</span>
                </h2>
                <span class="badge-soft badge-soft-primary">{{ $siswa->kelas->nama_kelas ?? '-' }}</span>
            </div>
            <div class="card-body-clean">
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Nama Lengkap</span>
                        <strong class="text-dark">{{ $siswa->nama }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">NISN / NIS</span>
                        <span class="font-monospace fw-semibold">{{ $siswa->nisn }} / {{ $siswa->nis }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Kompetensi</span>
                        <span>{{ $siswa->kelas->kompetensi_keahlian }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Tarif Ketetapan</span>
                        <span class="fw-bold font-monospace text-primary">Rp {{ number_format($siswa->spp->nominal, 0, ',', '.') }} / bln</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Tahun Ajaran</span>
                        <span>T.A {{ $siswa->spp->tahun }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Matriks 12 Bulan Akademik Visual -->
        <div class="dribbble-card">
            <div class="card-header-clean">
                <h2 class="card-header-title">
                    <i class="bi bi-calendar2-check text-success"></i>
                    <span>Status Kalender SPP 12 Bulan</span>
                </h2>
                <span class="badge {{ count($bulanTerbayar) == 12 ? 'bg-success' : 'bg-warning text-dark' }} px-2 py-1 rounded-pill">
                    {{ count($bulanTerbayar) }}/12 Bulan Lunas
                </span>
            </div>
            <div class="card-body-clean">
                <div class="d-flex align-items-center justify-content-between mb-3 p-2 rounded-2 bg-light border">
                    <div class="small text-muted">Progress Setoran:</div>
                    <div class="fw-bold font-monospace text-dark">{{ round((count($bulanTerbayar) / 12) * 100) }}%</div>
                </div>
                <div class="progress mb-3" style="height: 6px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ (count($bulanTerbayar) / 12) * 100 }}%"></div>
                </div>

                <div class="row g-2">
                    @foreach($bulanList as $bln)
                        @php 
                            $isPaid = in_array($bln, $bulanTerbayar);
                            $trxData = $isPaid ? $historyPembayaran->firstWhere('bulan_dibayar', $bln) : null;
                        @endphp
                        <div class="col-6 col-sm-4">
                            <div class="p-2 text-center rounded-2 border position-relative transition-all {{ $isPaid ? 'border-success-subtle' : 'border-light-subtle' }}" style="{{ $isPaid ? 'background-color: #f0fdf4;' : 'background-color: #fafafa;' }}">
                                <div class="d-flex align-items-center justify-content-center gap-1 mb-1">
                                    @if($isPaid)
                                        <i class="bi bi-check-circle-fill text-success" style="font-size: 13px;"></i>
                                        <span class="fw-bold text-success" style="font-size: 11px;">LUNAS</span>
                                    @else
                                        <i class="bi bi-hourglass-split text-muted" style="font-size: 13px;"></i>
                                        <span class="text-muted" style="font-size: 11px;">BELUM</span>
                                    @endif
                                </div>
                                <div class="fw-semibold text-dark" style="font-size: 12px;">{{ $bln }}</div>
                                @if($isPaid && $trxData)
                                    <div class="text-muted font-monospace mt-1" style="font-size: 9.5px;">{{ $trxData->metode_pembayaran ?: 'Tunai' }}</div>
                                @else
                                    <div class="text-muted font-monospace mt-1" style="font-size: 9.5px;">Rp {{ number_format($siswa->spp->nominal, 0, ',', '.') }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    <!-- Form Pembayaran & Histori -->
    <div class="col-12 col-lg-7">
        
        <div class="dribbble-card mb-4">
            <div class="card-header-clean">
                <h2 class="card-header-title">
                    <i class="bi bi-cash-stack text-primary"></i>
                    <span>Formulir Setoran SPP</span>
                </h2>
            </div>
            <div class="card-body-clean">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">
                    <input type="hidden" name="id_spp" value="{{ $siswa->id_spp }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Tanggal Bayar</label>
                            <input type="date" name="tgl_bayar" class="form-control-modern w-100" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Tahun Buku</label>
                            <input type="number" name="tahun_dibayar" class="form-control-modern w-100" value="{{ $siswa->spp->tahun }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Pilih Bulan SPP</label>
                            <select name="bulan_dibayar" class="form-control-modern w-100" required>
                                <option value="">-- Pilih Bulan --</option>
                                @foreach($bulanList as $bln)
                                    @php $sudah = in_array($bln, $bulanTerbayar); @endphp
                                    <option value="{{ $bln }}" {{ $sudah ? 'disabled' : '' }}>
                                        {{ $bln }} {{ $sudah ? '(Sudah Lunas)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Jumlah Bayar (Rp)</label>
                            <input type="number" name="jumlah_bayar" class="form-control-modern w-100 font-monospace" value="{{ $siswa->spp->nominal }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="selectMetodeBayar" class="form-control-modern w-100" required onchange="toggleMetodeInfo(this.value)">
                                <option value="Tunai">💵 Tunai / Cash di Kasir TU</option>
                                <option value="QRIS">📱 QRIS Dinamis (BCA/Mandiri/GoPay/Dana)</option>
                                <option value="Transfer BCA">🏦 Transfer Bank BCA</option>
                                <option value="Transfer Mandiri">🏦 Transfer Bank Mandiri</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="boxNomorRef">
                            <label class="form-label small fw-bold text-muted" id="labelNomorRef">Nomor Referensi Transaksi</label>
                            <input type="text" name="nomor_referensi" id="inputNomorRef" class="form-control-modern w-100 font-monospace" placeholder="Otomatis digenerate jika kosong">
                        </div>
                    </div>

                    <!-- Petunjuk Transfer / QRIS Pop-up Card -->
                    <div id="infoMetodeBox" class="mt-3 p-3 rounded-3 border" style="display: none; background: #f8fafc;">
                        <div id="qrisDetail" style="display: none;" class="d-flex align-items-center gap-3">
                            <div class="bg-white p-2 border rounded text-center shadow-sm">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=SMK_JP1_SPP_{{ $siswa->nisn }}_{{ $siswa->spp->nominal }}" alt="QRIS SMK JP1" style="width: 90px; height: 90px;">
                                <div class="small fw-bold text-dark mt-1" style="font-size: 10px;">SCAN QRIS</div>
                            </div>
                            <div>
                                <div class="fw-bold text-dark"><i class="bi bi-qr-code-scan text-primary me-1"></i> QRIS SMK JAKARTA PUSAT 1 (NMID: ID10293847561)</div>
                                <div class="text-muted small mt-1">Dukung pembayaran via BCA Mobile, Livin, GoPay, OVO, ShopeePay & Dana.</div>
                                <div class="small text-success fw-semibold mt-1"><i class="bi bi-check-circle-fill me-1"></i> Verifikasi real-time instan ke rekening sekolah.</div>
                            </div>
                        </div>
                        <div id="bcaDetail" style="display: none;">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fw-bold text-primary"><i class="bi bi-bank2 me-1"></i> Bank Central Asia (BCA)</div>
                                    <div class="text-muted small">No. Rekening Yayasan: <strong class="text-dark font-monospace fs-6">8271-0098-3412</strong></div>
                                    <div class="text-muted small">Atas Nama: <strong>SMK JAKARTA PUSAT 1 (SPP)</strong></div>
                                </div>
                                <span class="badge bg-primary text-white px-2 py-1">BCA Transfer / VA</span>
                            </div>
                        </div>
                        <div id="mandiriDetail" style="display: none;">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fw-bold text-warning text-dark"><i class="bi bi-bank me-1"></i> Bank Mandiri</div>
                                    <div class="text-muted small">No. Rekening: <strong class="text-dark font-monospace fs-6">123-00-9876543-2</strong></div>
                                    <div class="text-muted small">Atas Nama: <strong>BENDAHARA SMK JAKARTA PUSAT 1</strong></div>
                                </div>
                                <span class="badge bg-warning text-dark px-2 py-1">Mandiri Bill</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                        <button type="submit" class="btn-modern btn-modern-primary py-2 px-4" onclick="return confirm('Proses setoran pembayaran SPP ini?')">
                            <i class="bi bi-check2-circle"></i>
                            <span>Proses & Terbitkan Kuitansi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Riwayat Pembayaran Siswa Ini -->
        <div class="dribbble-card">
            <div class="card-header-clean">
                <h2 class="card-header-title">
                    <i class="bi bi-receipt-cutoff text-primary"></i>
                    <span>Riwayat Pembayaran Siswa</span>
                </h2>
                <span class="text-muted small">{{ count($historyPembayaran) }} Kuitansi</span>
            </div>
            <div class="table-responsive">
                <table class="table-dribbble">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Bayar</th>
                            <th>Bulan</th>
                            <th>Petugas TU</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center" style="width: 50px;">Aksi</th>
                        </tr>
                    </thead>
                    <thead>
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th>Tanggal</th>
                            <th>Bulan SPP</th>
                            <th>Metode</th>
                            <th>Petugas</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center" style="width: 50px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($historyPembayaran as $idx => $hp)
                            <tr>
                                <td class="text-muted" style="font-size: 12px;">{{ $idx + 1 }}</td>
                                <td class="font-monospace text-muted" style="font-size: 12.5px;">{{ \Carbon\Carbon::parse($hp->tgl_bayar)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge-soft badge-soft-success">{{ $hp->bulan_dibayar }} {{ $hp->tahun_dibayar }}</span>
                                </td>
                                <td>
                                    @php $m = $hp->metode_pembayaran ?: 'Tunai'; @endphp
                                    @if($m === 'QRIS')
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size: 11px;"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                                    @elseif(str_contains($m, 'BCA'))
                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-0.5" style="font-size: 11px;"><i class="bi bi-bank me-1"></i>BCA</span>
                                    @elseif(str_contains($m, 'Mandiri'))
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0.5" style="font-size: 11px;"><i class="bi bi-bank2 me-1"></i>Mandiri</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-0.5" style="font-size: 11px;"><i class="bi bi-cash me-1"></i>Tunai</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $hp->petugas->nama_petugas ?? 'Kasir TU' }}</td>
                                <td class="text-end fw-bold font-monospace text-dark">
                                    Rp {{ number_format($hp->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('transaksi.cetak', $hp->id_pembayaran) }}" target="_blank" class="btn-modern btn-modern-secondary py-1 px-2" title="Cetak Kuitansi Thermal">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada transaksi pembayaran untuk siswa ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
    function toggleMetodeInfo(val) {
        const infoBox = document.getElementById('infoMetodeBox');
        const qris = document.getElementById('qrisDetail');
        const bca = document.getElementById('bcaDetail');
        const mandiri = document.getElementById('mandiriDetail');
        const inputRef = document.getElementById('inputNomorRef');

        infoBox.style.display = 'block';
        qris.style.display = 'none';
        bca.style.display = 'none';
        mandiri.style.display = 'none';

        if (val === 'QRIS') {
            qris.style.display = 'flex';
            inputRef.placeholder = 'Contoh: QRIS-982187312';
        } else if (val === 'Transfer BCA') {
            bca.style.display = 'block';
            inputRef.placeholder = 'Contoh: BCA-827100983412';
        } else if (val === 'Transfer Mandiri') {
            mandiri.style.display = 'block';
            inputRef.placeholder = 'Contoh: MDR-123009876543';
        } else {
            infoBox.style.display = 'none';
            inputRef.placeholder = 'Otomatis digenerate sistem jika kosong';
        }
    }
</script>
@endsection
