@extends('layouts.app')

@section('title', 'Tarif SPP')

@section('content')

<div class="page-header-container">
    <div>
        <h1 class="page-header-title">Master Tarif SPP</h1>
        <p class="page-header-desc">Penetapan besaran tarif bulanan iuran SPP menurut tahun ajaran</p>
    </div>
    <div>
        <button type="button" class="btn btn-pro btn-pro-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSpp">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Tarif Baru</span>
        </button>
    </div>
</div>

<div class="card-pro">
    <div class="card-pro-header">
        <h2 class="card-pro-title">
            <i class="bi bi-tags text-muted"></i>
            <span>Daftar Ketetapan Tarif SPP</span>
        </h2>
        <span class="text-muted small">Total: {{ $spp->total() }} Ketetapan</span>
    </div>
    <div class="table-responsive">
        <table class="table-pro">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Tahun Ajaran</th>
                    <th>Besaran Nominal Bulanan</th>
                    <th>Format Terbilang</th>
                    <th class="text-center" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($spp as $s)
                    <tr>
                        <td class="text-muted" style="font-size: 12px;">#{{ $s->id_spp }}</td>
                        <td>
                            <strong class="text-dark">Tahun {{ $s->tahun }}</strong>
                        </td>
                        <td>
                            <strong class="text-dark">Rp {{ number_format($s->nominal, 0, ',', '.') }}</strong>
                        </td>
                        <td class="text-muted" style="font-size: 12px;">
                            IDR {{ number_format($s->nominal, 2) }}
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="btn btn-pro btn-pro-outline btn-sm py-1 px-2" title="Edit"
                                    data-bs-toggle="modal" data-bs-target="#modalEditSpp"
                                    data-id="{{ $s->id_spp }}"
                                    data-tahun="{{ $s->tahun }}"
                                    data-nominal="{{ $s->nominal }}">
                                    <i class="bi bi-pencil text-muted"></i>
                                </button>
                                <form action="{{ route('spp.destroy', $s->id_spp) }}" method="POST" class="d-inline m-0 p-0"
                                    onsubmit="return confirm('Hapus tarif SPP tahun {{ $s->tahun }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-pro btn-pro-outline btn-sm py-1 px-2" title="Hapus">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            Belum ada master tarif SPP.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($spp->hasPages())
        <div class="card-pro-footer bg-white">
            {{ $spp->links() }}
        </div>
    @endif
</div>

<!-- Modal Tambah SPP -->
<div class="modal fade" id="modalTambahSpp" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-sm rounded-2">
            <form action="{{ route('spp.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold fs-6">Tambah Ketetapan Tarif SPP</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label-pro">Tahun Ajaran (4 Digit Angka)</label>
                        <input type="number" name="tahun" class="form-control form-control-pro" placeholder="Contoh: 2026" min="2020" max="2099" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Besaran Nominal Bulanan (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted" style="font-size:12px;">Rp</span>
                            <input type="number" name="nominal" class="form-control form-control-pro" placeholder="Contoh: 600000" min="10000" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-pro btn-pro-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pro btn-pro-primary">Simpan Tarif</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit SPP -->
<div class="modal fade" id="modalEditSpp" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-sm rounded-2">
            <form id="formEditSpp" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold fs-6">Edit Ketetapan Tarif SPP</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label-pro">Tahun Ajaran</label>
                        <input type="number" name="tahun" id="edit_tahun" class="form-control form-control-pro" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Nominal Bulanan (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted" style="font-size:12px;">Rp</span>
                            <input type="number" name="nominal" id="edit_nominal" class="form-control form-control-pro" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-pro btn-pro-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pro btn-pro-primary">Perbarui Tarif</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('modalEditSpp').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const id = btn.getAttribute('data-id');
        document.getElementById('formEditSpp').action = '/spp/' + id;
        document.getElementById('edit_tahun').value = btn.getAttribute('data-tahun');
        document.getElementById('edit_nominal').value = btn.getAttribute('data-nominal');
    });
</script>
@endsection
