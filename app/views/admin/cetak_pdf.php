<?php
// ==============================================================================
// VIEW CETAK PDF – DATA ABSENSI KARYAWAN SELAMA SEBULAN (SIAKAR)
// Halaman standalone: tanpa sidebar/header admin, auto-print via window.print()
// ==============================================================================

$nama_bulan_indo = [
    1=>'Januari', 2=>'Februari', 3=>'Maret',    4=>'April',
    5=>'Mei',     6=>'Juni',     7=>'Juli',      8=>'Agustus',
    9=>'September',10=>'Oktober',11=>'November', 12=>'Desember'
];

$bulan_aktif        = $data['bulan_pilih'];
$tahun_aktif        = $data['tahun_pilih'];
$karyawan_terpilih  = $data['karyawan_pilih'];
$num_days           = $data['num_days'];
$dicetak_oleh       = $data['dicetak_oleh'];
$waktu_cetak        = $data['waktu_cetak'];

// ---- Akumulasi statistik global ----
$total_hadir_global  = 0;
$total_izin_global   = 0;
$total_sakit_global  = 0;
$total_cuti_global   = 0;
$total_alfa_global   = 0;
$total_karyawan      = count($data['rekap_data']);

foreach ($data['rekap_data'] as $k) {
    $total_hadir_global  += $k['summary']['hadir'];
    $total_izin_global   += $k['summary']['izin'];
    $total_sakit_global  += $k['summary']['sakit'];
    $total_cuti_global   += $k['summary']['cuti'];
    $total_alfa_global   += $k['summary']['alfa'];
}

$total_seluruh_absensi    = $total_hadir_global + $total_izin_global + $total_sakit_global + $total_cuti_global + $total_alfa_global;
$rata_persentase_kehadiran = 0;
if ($total_karyawan > 0) {
    $jumlah_persen = 0;
    foreach ($data['rekap_data'] as $k) { $jumlah_persen += $k['summary']['persentase']; }
    $rata_persentase_kehadiran = round($jumlah_persen / $total_karyawan, 2);
}
$total_hari_kerja_gabungan = $total_karyawan * $data['total_hari_kerja_kantor'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA ABSENSI KARYAWAN – <?= $nama_bulan_indo[$bulan_aktif]; ?> <?= $tahun_aktif; ?></title>
    <style>
        /* ====== RESET & BASE ====== */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 8.5pt;
            color: #1a1a2e;
            background: #fff;
            padding: 14mm 12mm 14mm 12mm;
        }

        /* ====== KAIDAH PRINT ====== */
        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm 8mm;
            }
            body { padding: 0; }
            .no-print { display: none !important; }
            table { page-break-inside: auto; }
            tr     { page-break-inside: avoid; }
            thead  { display: table-header-group; }
        }

        /* ====== HEADER DOKUMEN ====== */
        .doc-header {
            text-align: center;
            border-bottom: 2.5px solid #0f172a;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .doc-header .instansi {
            font-size: 10pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
        }
        .doc-header .judul {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #0f172a;
            margin: 2px 0;
        }
        .doc-header .sub {
            font-size: 9pt;
            color: #334155;
            margin-top: 1px;
        }

        /* ====== META INFO CETAK ====== */
        .meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 7.5pt;
            color: #475569;
            margin-bottom: 8px;
        }

        /* ====== TABEL ABSENSI ====== */
        .tabel-absensi {
            width: 100%;
            border-collapse: collapse;
            font-size: 7pt;
            margin-bottom: 10px;
        }
        .tabel-absensi thead tr:first-child th {
            background-color: #0f172a;
            color: #ffffff;
            padding: 4px 3px;
            text-align: center;
            border: 0.5px solid #334155;
            font-size: 7pt;
            font-weight: bold;
        }
        .tabel-absensi thead tr:nth-child(2) th {
            background-color: #334155;
            color: #e2e8f0;
            padding: 2px 1px;
            text-align: center;
            border: 0.5px solid #475569;
            font-size: 6pt;
            font-weight: bold;
        }
        .tabel-absensi thead tr:nth-child(2) th.weekend {
            background-color: #b91c1c;
            color: #ffffff;
        }
        .tabel-absensi tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .tabel-absensi tbody td {
            border: 0.5px solid #cbd5e1;
            padding: 2px 2px;
            text-align: center;
            vertical-align: middle;
            font-size: 7pt;
        }
        .tabel-absensi tbody td.td-nama {
            text-align: left;
            font-weight: bold;
            padding: 2px 4px;
            white-space: nowrap;
        }
        .tabel-absensi tbody td.td-posisi {
            text-align: left;
            color: #475569;
            padding: 2px 4px;
            white-space: nowrap;
        }
        .tabel-absensi tbody td.td-libur {
            background-color: #f1f5f9;
        }
        .tabel-absensi tbody td.td-hadir  { color: #059669; font-weight: bold; }
        .tabel-absensi tbody td.td-izin   { color: #d97706; font-weight: bold; }
        .tabel-absensi tbody td.td-sakit  { color: #dc2626; font-weight: bold; }
        .tabel-absensi tbody td.td-cuti   { color: #7c3aed; font-weight: bold; }
        .tabel-absensi tbody td.td-alfa   { color: #991b1b; font-weight: bold; }
        .tabel-absensi tbody td.td-summary {
            background-color: #f0f9ff;
            font-weight: bold;
            font-size: 7.5pt;
        }
        .tabel-absensi tbody td.td-persen {
            background-color: #f0fdf4;
            font-weight: bold;
            color: #065f46;
            font-size: 7.5pt;
        }

        /* ====== BARIS TOTAL BAWAH ====== */
        .tabel-absensi tfoot td {
            background-color: #1e293b;
            color: #f1f5f9;
            border: 0.5px solid #334155;
            padding: 3px 2px;
            text-align: center;
            font-weight: bold;
            font-size: 7.5pt;
        }
        .tabel-absensi tfoot td.td-total-label {
            text-align: left;
            padding: 3px 5px;
            background-color: #0f172a;
            font-size: 7.5pt;
        }

        /* ====== RINGKASAN KPI ====== */
        .ringkasan-wrap {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        .kpi-box {
            flex: 1;
            min-width: 90px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 6px 8px;
            text-align: center;
            background: #f8fafc;
        }
        .kpi-box .kpi-label {
            font-size: 6.5pt;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.3px;
        }
        .kpi-box .kpi-value {
            font-size: 16pt;
            font-weight: bold;
            line-height: 1.2;
            margin: 1px 0;
        }
        .kpi-box .kpi-sub {
            font-size: 6pt;
            color: #94a3b8;
        }
        .kpi-hadir  .kpi-value { color: #059669; }
        .kpi-izin   .kpi-value { color: #d97706; }
        .kpi-sakit  .kpi-value { color: #dc2626; }
        .kpi-cuti   .kpi-value { color: #7c3aed; }
        .kpi-alfa   .kpi-value { color: #991b1b; }
        .kpi-persen .kpi-value { color: #1d4ed8; }

        /* ====== LEGENDA ====== */
        .legenda {
            font-size: 7pt;
            color: #475569;
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }
        .legenda strong { color: #1e293b; }

        /* ====== FOOTER DOKUMEN ====== */
        .doc-footer {
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            font-size: 7.5pt;
            color: #475569;
        }
        .ttd-box {
            text-align: center;
            width: 160px;
        }
        .ttd-box .ttd-garis {
            margin-top: 40px;
            border-top: 1px solid #1e293b;
            padding-top: 3px;
            font-weight: bold;
            color: #0f172a;
        }
        .ttd-box .ttd-sub { font-size: 6.5pt; color: #64748b; }

        /* ====== TOMBOL (HANYA TAMPIL DI LAYAR) ====== */
        .btn-print-wrap {
            text-align: right;
            margin-bottom: 12px;
        }
        .btn-print {
            background-color: #0f172a;
            color: #ffffff;
            border: none;
            padding: 7px 18px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 9pt;
            font-weight: bold;
        }
        .btn-print:hover { background-color: #1e293b; }
        .btn-close-tab {
            background-color: #dc2626;
            color: #ffffff;
            border: none;
            padding: 7px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 9pt;
            font-weight: bold;
            margin-left: 6px;
        }
        .btn-close-tab:hover { background-color: #b91c1c; }
    </style>
</head>
<body>

<!-- ===== TOMBOL CETAK (TIDAK TERCETAK) ===== -->
<div class="btn-print-wrap no-print">
    <button class="btn-print" onclick="window.print()">
        🖨 Cetak / Simpan PDF
    </button>
    <button class="btn-close-tab" onclick="window.close()">
        ✕ Tutup
    </button>
</div>

<!-- ===== HEADER DOKUMEN ===== -->
<div class="doc-header">
    <div class="instansi">SISTEM INFORMASI ABSENSI KARYAWAN (SIAKAR)</div>
    <div class="judul">DATA ABSENSI KARYAWAN SELAMA SEBULAN</div>
    <div class="sub">
        Periode: 1 – <?= $num_days; ?> <?= $nama_bulan_indo[$bulan_aktif]; ?> <?= $tahun_aktif; ?>
        <?php if ($karyawan_terpilih !== null) : ?>
            &nbsp;|&nbsp; <strong>Filter: 1 Karyawan Terpilih</strong>
        <?php else : ?>
            &nbsp;|&nbsp; Seluruh Karyawan Aktif
        <?php endif; ?>
    </div>
</div>

<!-- ===== META INFO ===== -->
<div class="meta-row">
    <span>Dicetak oleh: <strong><?= htmlspecialchars($dicetak_oleh); ?></strong></span>
    <span>Tanggal Cetak: <strong><?= $waktu_cetak; ?></strong></span>
    <span>Jumlah Karyawan: <strong><?= $total_karyawan; ?> orang</strong></span>
    <span>Hari Kerja: <strong><?= $data['total_hari_kerja_kantor']; ?> hari/bulan</strong></span>
</div>

<!-- ===== RINGKASAN KPI ===== -->
<div class="ringkasan-wrap">
    <div class="kpi-box kpi-hadir">
        <div class="kpi-label">Total Hadir</div>
        <div class="kpi-value"><?= $total_hadir_global; ?></div>
        <div class="kpi-sub"><?= $total_seluruh_absensi > 0 ? round(($total_hadir_global/$total_seluruh_absensi)*100,1) : 0; ?>% dari total</div>
    </div>
    <div class="kpi-box kpi-izin">
        <div class="kpi-label">Total Izin</div>
        <div class="kpi-value"><?= $total_izin_global; ?></div>
        <div class="kpi-sub"><?= $total_seluruh_absensi > 0 ? round(($total_izin_global/$total_seluruh_absensi)*100,1) : 0; ?>% dari total</div>
    </div>
    <div class="kpi-box kpi-sakit">
        <div class="kpi-label">Total Sakit</div>
        <div class="kpi-value"><?= $total_sakit_global; ?></div>
        <div class="kpi-sub"><?= $total_seluruh_absensi > 0 ? round(($total_sakit_global/$total_seluruh_absensi)*100,1) : 0; ?>% dari total</div>
    </div>
    <div class="kpi-box kpi-cuti">
        <div class="kpi-label">Total Cuti</div>
        <div class="kpi-value"><?= $total_cuti_global; ?></div>
        <div class="kpi-sub"><?= $total_seluruh_absensi > 0 ? round(($total_cuti_global/$total_seluruh_absensi)*100,1) : 0; ?>% dari total</div>
    </div>
    <div class="kpi-box kpi-alfa">
        <div class="kpi-label">Total Alfa</div>
        <div class="kpi-value"><?= $total_alfa_global; ?></div>
        <div class="kpi-sub"><?= $total_seluruh_absensi > 0 ? round(($total_alfa_global/$total_seluruh_absensi)*100,1) : 0; ?>% dari total</div>
    </div>
    <div class="kpi-box kpi-persen" style="min-width:120px;">
        <div class="kpi-label">Rata-rata Kehadiran</div>
        <div class="kpi-value"><?= $rata_persentase_kehadiran; ?>%</div>
        <div class="kpi-sub"><?= $total_hadir_global; ?> / <?= $total_hari_kerja_gabungan; ?> hari kerja</div>
    </div>
</div>

<!-- ===== TABEL ABSENSI ===== -->
<table class="tabel-absensi">
    <thead>
        <tr>
            <th rowspan="2" style="width:18px;">No.</th>
            <th rowspan="2" style="text-align:left; width:100px; padding-left:4px;">Nama Karyawan</th>
            <th rowspan="2" style="text-align:left; width:70px; padding-left:4px;">Jabatan</th>
            <th colspan="<?= $num_days; ?>">Tanggal (<?= $nama_bulan_indo[$bulan_aktif]; ?> <?= $tahun_aktif; ?>)</th>
            <th rowspan="2" style="width:22px;">H</th>
            <th rowspan="2" style="width:20px;">I</th>
            <th rowspan="2" style="width:20px;">S</th>
            <th rowspan="2" style="width:20px;">C</th>
            <th rowspan="2" style="width:20px;">A</th>
            <th rowspan="2" style="width:40px;">% Hadir</th>
        </tr>
        <tr>
            <?php
            $day_map = ['Mon'=>'Sen','Tue'=>'Sel','Wed'=>'Rab','Thu'=>'Kam','Fri'=>'Jum','Sat'=>'Sab','Sun'=>'Min'];
            for ($d = 1; $d <= $num_days; $d++) :
                $date_str  = "$tahun_aktif-" . str_pad($bulan_aktif,2,'0',STR_PAD_LEFT) . "-" . str_pad($d,2,'0',STR_PAD_LEFT);
                $day_en    = date('D', strtotime($date_str));
                $day_indo  = $day_map[$day_en] ?? 'Sen';
                $is_wknd   = ($day_indo === 'Sab' || $day_indo === 'Min');
            ?>
                <th class="<?= $is_wknd ? 'weekend' : ''; ?>" style="width:14px;">
                    <div><?= $d; ?></div>
                    <div style="font-size:5.5pt;opacity:0.85;"><?= $day_indo; ?></div>
                </th>
            <?php endfor; ?>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($data['rekap_data'])) : ?>
            <tr>
                <td colspan="<?= $num_days + 9; ?>" style="text-align:center; padding:12px; color:#94a3b8;">
                    Tidak ada data absensi untuk periode ini.
                </td>
            </tr>
        <?php else : $no = 1; foreach ($data['rekap_data'] as $k) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td class="td-nama"><?= htmlspecialchars($k['nama']); ?></td>
                <td class="td-posisi"><?= htmlspecialchars($k['posisi']); ?></td>

                <?php for ($d = 1; $d <= $num_days; $d++) :
                    $status  = $k['status_harian'][$d] ?? 'Belum';
                    $simbol  = '·';
                    $td_cls  = '';
                    if      ($status === 'Libur') { $simbol = '–'; $td_cls = 'td-libur'; }
                    elseif  ($status === 'Hadir') { $simbol = '✔'; $td_cls = 'td-hadir'; }
                    elseif  ($status === 'Izin')  { $simbol = 'I'; $td_cls = 'td-izin';  }
                    elseif  ($status === 'Sakit') { $simbol = 'S'; $td_cls = 'td-sakit'; }
                    elseif  ($status === 'Cuti')  { $simbol = 'C'; $td_cls = 'td-cuti';  }
                    elseif  ($status === 'Alfa')  { $simbol = 'A'; $td_cls = 'td-alfa';  }
                ?>
                    <td class="<?= $td_cls; ?>"><?= $simbol; ?></td>
                <?php endfor; ?>

                <td class="td-summary"><?= $k['summary']['hadir']; ?></td>
                <td class="td-summary"><?= $k['summary']['izin']; ?></td>
                <td class="td-summary"><?= $k['summary']['sakit']; ?></td>
                <td class="td-summary"><?= $k['summary']['cuti']; ?></td>
                <td class="td-summary"><?= $k['summary']['alfa']; ?></td>
                <td class="td-persen"><?= $k['summary']['persentase']; ?>%</td>
            </tr>
        <?php endforeach; endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" class="td-total-label">TOTAL KESELURUHAN</td>
            <!-- Kolom hari kosong (tidak dijumlah per hari) -->
            <?php for ($d = 1; $d <= $num_days; $d++) : ?>
                <td></td>
            <?php endfor; ?>
            <td><?= $total_hadir_global; ?></td>
            <td><?= $total_izin_global; ?></td>
            <td><?= $total_sakit_global; ?></td>
            <td><?= $total_cuti_global; ?></td>
            <td><?= $total_alfa_global; ?></td>
            <td><?= $rata_persentase_kehadiran; ?>%</td>
        </tr>
    </tfoot>
</table>

<!-- ===== LEGENDA ===== -->
<div class="legenda">
    <strong>Keterangan:</strong>
    <span>✔ = Hadir</span>
    <span>I = Izin</span>
    <span>S = Sakit</span>
    <span>C = Cuti</span>
    <span>A = Alfa (tidak hadir tanpa keterangan)</span>
    <span>– = Libur / Akhir Pekan</span>
    <span>· = Belum ada data</span>
    <span style="margin-left:auto; color:#94a3b8;">*Persentase dihitung dari <?= $data['total_hari_kerja_kantor']; ?> hari kerja kantor dalam sebulan</span>
</div>

<!-- ===== FOOTER TTD ===== -->
<div class="doc-footer">
    <div class="ttd-box">
        <div>Diperiksa Oleh,</div>
        <div class="ttd-garis">Kepala Bagian SDM</div>
        <div class="ttd-sub">NIP/NIK. ___________</div>
    </div>
    <div style="text-align:center; font-size:7pt; color:#94a3b8; align-self:flex-end;">
        Dokumen ini dicetak dari sistem SIAKAR pada <?= $waktu_cetak; ?><br>
        Harap simpan sebagai arsip resmi kehadiran.
    </div>
    <div class="ttd-box">
        <div>Mengetahui,</div>
        <div class="ttd-garis">Pimpinan / Direktur</div>
        <div class="ttd-sub">NIP/NIK. ___________</div>
    </div>
</div>

</body>
</html>