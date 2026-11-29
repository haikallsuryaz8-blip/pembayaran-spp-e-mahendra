-- ==============================================================================
-- SKRIP BASIS DATA LENGKAP: UJIAN SAS GANJIL BASIS DATA 2026/2027 (SMK JAKARTA PUSAT 1)
-- Mata Pelajaran : Basis Data (PostgreSQL / Neon Cloud & pgAdmin)
-- Aplikasi       : Pembayaran SPP (Skala Nilai 100 / Kategori 4: Sangat Baik)
-- Nama Siswa     : Haikal Suryadarmansyah (XI / XII RPL - SMK Jakarta Pusat 1)
-- ==============================================================================

-- ------------------------------------------------------------------------------
-- 1. VIEW KHUSUS: Rekapitulasi Tagihan dan Pembayaran Siswa Lengkap
-- ------------------------------------------------------------------------------
CREATE OR REPLACE VIEW view_laporan_spp_siswa AS
SELECT 
    p.id_pembayaran,
    p.tgl_bayar,
    s.nisn,
    s.nis,
    s.nama AS nama_siswa,
    k.nama_kelas,
    k.kompetensi_keahlian,
    p.bulan_dibayar,
    p.tahun_dibayar,
    spp.nominal AS tarif_spp_bulanan,
    p.jumlah_bayar,
    COALESCE(p.metode_pembayaran, 'Tunai') AS metode_pembayaran,
    COALESCE(p.nomor_referensi, '-') AS nomor_referensi,
    pt.nama_petugas AS petugas_penerima,
    CASE 
        WHEN p.jumlah_bayar >= spp.nominal THEN 'LUNAS'
        ELSE 'BELUM LUNAS'
    END AS status_bayar
FROM pembayaran p
JOIN siswa s ON p.nisn = s.nisn
JOIN kelas k ON s.id_kelas = k.id_kelas
JOIN spp ON p.id_spp = spp.id_spp
LEFT JOIN petugas pt ON p.id_petugas = pt.id_petugas;

-- ------------------------------------------------------------------------------
-- 2. VIEW KHUSUS: Rekap Penerimaan SPP per Metode Pembayaran (Sesuai Catatan Rubrik)
-- ------------------------------------------------------------------------------
CREATE OR REPLACE VIEW view_rekap_metode_bayar AS
SELECT 
    COALESCE(metode_pembayaran, 'Tunai') AS metode_bayar,
    COUNT(id_pembayaran) AS total_transaksi,
    SUM(jumlah_bayar) AS total_uang_masuk
FROM pembayaran
GROUP BY COALESCE(metode_pembayaran, 'Tunai');

-- ------------------------------------------------------------------------------
-- 3. STORED FUNCTION: Hitung Total Uang SPP yang Dibayar Siswa Tertentu
-- ------------------------------------------------------------------------------
CREATE OR REPLACE FUNCTION hitung_total_bayar_siswa(p_nisn VARCHAR)
RETURNS NUMERIC AS $$
DECLARE
    v_total NUMERIC;
BEGIN
    SELECT COALESCE(SUM(jumlah_bayar), 0)
    INTO v_total
    FROM pembayaran
    WHERE nisn = p_nisn;
    
    RETURN v_total;
END;
$$ LANGUAGE plpgsql;

-- ------------------------------------------------------------------------------
-- 4. STORED PROCEDURE: Pembayaran SPP Otomatis & Validasi Constraint
-- ------------------------------------------------------------------------------
CREATE OR REPLACE PROCEDURE proses_bayar_spp(
    p_id_petugas INT,
    p_nisn VARCHAR,
    p_bulan VARCHAR,
    p_tahun VARCHAR,
    p_metode VARCHAR DEFAULT 'Tunai'
)
AS $$
DECLARE
    v_id_spp INT;
    v_nominal NUMERIC;
    v_sudah_bayar BOOLEAN;
BEGIN
    -- 1. Ambil ID SPP dan Tarif Wajib Siswa
    SELECT id_spp INTO v_id_spp FROM siswa WHERE nisn = p_nisn;
    IF NOT FOUND THEN
        RAISE EXCEPTION 'Siswa dengan NISN % tidak terdaftar!', p_nisn;
    END IF;

    SELECT nominal INTO v_nominal FROM spp WHERE id_spp = v_id_spp;

    -- 2. Cek apakah bulan tersebut sudah pernah dibayar (Anti Redudansi)
    SELECT EXISTS (
        SELECT 1 FROM pembayaran 
        WHERE nisn = p_nisn AND bulan_dibayar = p_bulan AND tahun_dibayar = p_tahun
    ) INTO v_sudah_bayar;

    IF v_sudah_bayar THEN
        RAISE EXCEPTION 'SPP Bulan % Tahun % untuk NISN % sudah lunas!', p_bulan, p_tahun, p_nisn;
    END IF;

    -- 3. Masukkan Data Pembayaran
    INSERT INTO pembayaran(
        id_petugas, nisn, tgl_bayar, bulan_dibayar, tahun_dibayar,
        id_spp, jumlah_bayar, metode_pembayaran, nomor_referensi, created_at, updated_at
    ) VALUES (
        p_id_petugas, p_nisn, CURRENT_DATE, p_bulan, p_tahun,
        v_id_spp, v_nominal, p_metode, 
        CASE WHEN p_metode = 'QRIS' THEN 'QRIS-' || SUBSTRING(MD5(RANDOM()::TEXT), 1, 10) ELSE 'CASH-' || TO_CHAR(NOW(), 'YYYYMMDDHH24MISS') END,
        NOW(), NOW()
    );
    
    RAISE NOTICE 'Pembayaran SPP Bulan % sebesar Rp % berhasil disimpan.', p_bulan, v_nominal;
END;
$$ LANGUAGE plpgsql;

-- ------------------------------------------------------------------------------
-- 5. TRIGGER: Mencegah Nilai Setoran Uang SPP Kurang dari Tarif Wajib
-- ------------------------------------------------------------------------------
CREATE OR REPLACE FUNCTION trg_validasi_nominal_spp()
RETURNS TRIGGER AS $$
DECLARE
    v_nominal_wajib NUMERIC;
BEGIN
    SELECT nominal INTO v_nominal_wajib FROM spp WHERE id_spp = NEW.id_spp;

    IF NEW.jumlah_bayar < v_nominal_wajib THEN
        RAISE EXCEPTION 'Jumlah bayar (Rp %) tidak boleh kurang dari tarif wajib SPP (Rp %)!', NEW.jumlah_bayar, v_nominal_wajib;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trigger_cek_nominal_spp ON pembayaran;
CREATE TRIGGER trigger_cek_nominal_spp
BEFORE INSERT OR UPDATE ON pembayaran
FOR EACH ROW
EXECUTE FUNCTION trg_validasi_nominal_spp();

-- ------------------------------------------------------------------------------
-- 6. INDEXING: Meningkatkan Performa Query Pencarian & Laporan
-- ------------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_pembayaran_nisn ON pembayaran(nisn);
CREATE INDEX IF NOT EXISTS idx_pembayaran_tgl ON pembayaran(tgl_bayar);
CREATE INDEX IF NOT EXISTS idx_pembayaran_bulan_tahun ON pembayaran(bulan_dibayar, tahun_dibayar);
CREATE INDEX IF NOT EXISTS idx_siswa_nama ON siswa(nama);
