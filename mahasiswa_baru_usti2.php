<?php
/*
 * ================================================================
 *  Aplikasi  : Mahasiswa Baru USTI
 *  Mata Kuliah: Software Quality Assurance (SQA)
 *  Prodi     : Teknik Informatika — USTI
 *  Versi     : 2026-2
 *
 *  Fitur SQA :
 *    - Deteksi otomatis tipe input (Karakter / Number / Kombinasi / Kosong)
 *    - Perubahan FOREGROUND (warna teks/ikon), BUKAN background
 *    - Riwayat pengujian berbasis PHP Session (tanpa database)
 *    - 4 skenario manual testing sesuai format tabel UAS
 *
 *  Cara Menjalankan:
 *    php -S localhost:8080
 *    Buka browser: http://localhost:8080/mahasiswa_baru_usti.php
 * ================================================================
 */

session_start();

/* ── Inisialisasi session log ──────────────────────────── */
if (!isset($_SESSION['log'])) {
    $_SESSION['log']     = [];
    $_SESSION['counter'] = 0;
}

/* ── Reset riwayat ─────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_log'])) {
    $_SESSION['log']     = [];
    $_SESSION['counter'] = 0;
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

/* ================================================================
   FUNGSI: deteksiInput($nilai)
   Mendeteksi tipe input dan menentukan warna FOREGROUND yang
   akan diterapkan pada teks hasil. Background TIDAK berubah.
   ================================================================ */
function deteksiInput(string $nilai): array
{
    /* Skenario 4 — Tanpa Entri Data (Kosong) */
    if ($nilai === '') {
        return [
            'no'        => 4,
            'skenario'  => 'Skenario 4 — Tanpa Entri Data (Kosong)',
            'tipe'      => 'Kosong',
            'status'    => 'GAGAL',
            'pesan'     => 'Validasi gagal! Nama mahasiswa tidak boleh kosong. '
                         . 'Silakan isi field terlebih dahulu.',
            'fg'        => '#DC2626',   /* Merah  — foreground GAGAL   */
            'fg_nama'   => 'Merah',
            'ikon'      => '✗',
        ];
    }

    /* Skenario 1 — Karakter (huruf & spasi saja) */
    if (preg_match('/^[a-zA-Z\s]+$/', $nilai)) {
        return [
            'no'        => 1,
            'skenario'  => 'Skenario 1 — Entri Data Karakter',
            'tipe'      => 'Karakter',
            'status'    => 'BERHASIL',
            'pesan'     => 'Data karakter berhasil diterima dan disimpan.',
            'fg'        => '#059669',   /* Hijau  — foreground Karakter */
            'fg_nama'   => 'Hijau',
            'ikon'      => '✓',
        ];
    }

    /* Skenario 2 — Number (angka saja) */
    if (preg_match('/^\d+$/', $nilai)) {
        return [
            'no'        => 2,
            'skenario'  => 'Skenario 2 — Entri Data Number',
            'tipe'      => 'Number',
            'status'    => 'BERHASIL',
            'pesan'     => 'Data number berhasil diterima dan disimpan.',
            'fg'        => '#2563EB',   /* Biru   — foreground Number   */
            'fg_nama'   => 'Biru',
            'ikon'      => '✓',
        ];
    }

    /* Skenario 3 — Karakter + Number (kombinasi) */
    return [
        'no'        => 3,
        'skenario'  => 'Skenario 3 — Entri Data Karakter + Number',
        'tipe'      => 'Karakter + Number',
        'status'    => 'BERHASIL',
        'pesan'     => 'Data kombinasi karakter + number berhasil diterima dan disimpan.',
        'fg'        => '#7C3AED',   /* Ungu   — foreground Kombinasi */
        'fg_nama'   => 'Ungu',
        'ikon'      => '✓',
    ];
}

/* ── Proses form submission ────────────────────────────── */
$input  = '';
$hasil  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnSave'])) {
    $input = trim($_POST['nama'] ?? '');
    $hasil = deteksiInput($input);

    /* Simpan ke riwayat session (tanpa database) */
    $_SESSION['counter']++;
    array_unshift($_SESSION['log'], [
        'no'      => $_SESSION['counter'],
        'waktu'   => date('d-m-Y H:i:s'),
        'nilai'   => $input === '' ? '(kosong)' : htmlspecialchars($input),
        'tipe'    => $hasil['tipe'],
        'status'  => $hasil['status'],
        'fg'      => $hasil['fg'],
        'fg_nama' => $hasil['fg_nama'],
    ]);
    /* Batasi 20 entri terbaru */
    $_SESSION['log'] = array_slice($_SESSION['log'], 0, 20);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mahasiswa Baru USTI — SQA</title>
  <style>
    /* ── Reset & Base ─────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', system-ui, sans-serif;
      background : #EEF2F7;
      color      : #1E293B;
      min-height : 100vh;
    }

    /* ── Site Header ──────────────────────────────────── */
    .site-header {
      background : #0D1B2A;
      padding    : 20px 24px 18px;
      text-align : center;
    }
    .site-header .chip {
      display       : inline-block;
      background    : #00B4D8;
      color         : #fff;
      font-size     : 10px;
      font-weight   : 700;
      letter-spacing: 2px;
      padding       : 3px 12px;
      border-radius : 20px;
      text-transform: uppercase;
      margin-bottom : 8px;
    }
    .site-header h1 {
      font-size  : 22px;
      font-weight: 700;
      color      : #FFFFFF;
    }
    .site-header p {
      font-size : 12px;
      color     : #94A3B8;
      margin-top: 3px;
    }

    /* ── Page Layout ──────────────────────────────────── */
    .wrap {
      max-width : 720px;
      margin    : 30px auto 60px;
      padding   : 0 16px;
    }

    /* ── Card ─────────────────────────────────────────── */
    .card {
      background   : #FFFFFF;
      border-radius: 16px;
      padding      : 28px 30px;
      box-shadow   : 0 2px 18px rgba(0,0,0,.07);
      margin-bottom: 20px;
    }
    .card-heading {
      font-size     : 11px;
      font-weight   : 700;
      letter-spacing: 1.4px;
      text-transform: uppercase;
      color         : #94A3B8;
      padding-bottom: 12px;
      border-bottom : 1px solid #F1F5F9;
      margin-bottom : 20px;
    }

    /* ── SQA Info Note ────────────────────────────────── */
    .info-note {
      font-size    : 12px;
      line-height  : 1.7;
      color        : #78350F;
      background   : #FFFBEB;
      border-left  : 3px solid #F59E0B;
      border-radius: 0 8px 8px 0;
      padding      : 10px 14px;
      margin-bottom: 22px;
    }

    /* ── Form ─────────────────────────────────────────── */
    .form-label {
      display     : block;
      font-size   : 13px;
      font-weight : 600;
      color       : #475569;
      margin-bottom: 8px;
    }
    .form-input {
      width        : 100%;
      padding      : 13px 16px;
      border       : 1.5px solid #CBD5E1;
      border-radius: 10px;
      font-size    : 15px;
      color        : #1E293B;
      background   : #F8FAFC;
      outline      : none;
      transition   : border-color .2s, box-shadow .2s;
    }
    .form-input:focus {
      border-color: #00B4D8;
      background  : #FFFFFF;
      box-shadow  : 0 0 0 3px rgba(0,180,216,.12);
    }

    .btn-save {
      width        : 100%;
      margin-top   : 14px;
      padding      : 14px;
      background   : #0D1B2A;
      color        : #FFFFFF;
      font-size    : 13px;
      font-weight  : 700;
      letter-spacing: 2.5px;
      border       : none;
      border-radius: 10px;
      cursor       : pointer;
      transition   : background .2s, transform .1s;
    }
    .btn-save:hover  { background: #1E3A5F; }
    .btn-save:active { transform : scale(.98); }

    /* ================================================================
       BLOK HASIL — Perubahan HANYA pada CSS property: color (foreground)
       background-color TIDAK pernah berubah, selalu #FFFFFF
       ================================================================ */
    .result-box {
      margin-top   : 22px;
      padding      : 22px 24px;
      background   : #FFFFFF;        /* ← BACKGROUND TETAP, tidak berubah */
      border       : 1.5px solid #E2E8F0;
      border-radius: 12px;
      animation    : fadeUp .35s ease both;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(12px); }
      to   { opacity: 1; transform: translateY(0);    }
    }

    .result-eyebrow {
      font-size     : 10px;
      font-weight   : 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color         : #94A3B8;         /* eyebrow selalu abu — tidak berubah */
      margin-bottom : 12px;
    }

    /*
     * Semua class di bawah ini hanya mengubah FOREGROUND (color).
     * Tidak ada background, border-color, maupun fill yang berubah.
     */
    .r-icon   { font-size: 40px; line-height: 1; display: block; }
    .r-status { font-size: 24px; font-weight: 800; margin: 6px 0 2px; }
    .r-tipe   { font-size: 13px; font-weight: 600; }
    .r-nilai  {
      font-size  : 16px;
      font-weight: 700;
      font-style : italic;
      margin     : 14px 0 4px;
      word-break : break-all;
    }
    .r-pesan  { font-size: 13px; line-height: 1.7; }

    .r-meta {
      margin-top : 14px;
      padding-top: 12px;
      border-top : 1px solid #F1F5F9;
      font-size  : 11px;
      color      : #94A3B8;           /* meta selalu abu — tidak berubah */
    }

    .fg-badge {
      display      : inline-flex;
      align-items  : center;
      gap          : 6px;
      margin-top   : 8px;
      padding      : 5px 12px;
      background   : #F8FAFC;
      border       : 1px solid #E2E8F0;
      border-radius: 20px;
      font-size    : 11px;
      color        : #64748B;
    }
    .fg-swatch {
      display      : inline-block;
      width        : 10px;
      height       : 10px;
      border-radius: 50%;
    }

    /* ── Legenda ──────────────────────────────────────── */
    .legend-grid {
      display              : grid;
      grid-template-columns: 1fr 1fr;
      gap                  : 10px;
    }
    .legend-item {
      display      : flex;
      align-items  : center;
      gap          : 12px;
      padding      : 11px 14px;
      background   : #F8FAFC;
      border       : 1px solid #E2E8F0;
      border-radius: 10px;
    }
    .l-dot {
      width        : 13px;
      height       : 13px;
      border-radius: 50%;
      flex-shrink  : 0;
    }
    .l-text strong { display: block; font-size: 13px; }
    .l-text span   { font-size: 11px; color: #64748B; }

    /* ── Tabel Riwayat ────────────────────────────────── */
    .tbl-scroll { overflow-x: auto; }
    table {
      width          : 100%;
      border-collapse: collapse;
      font-size      : 13px;
    }
    thead tr { background: #0D1B2A; }
    thead th {
      padding    : 10px 14px;
      color      : #FFFFFF;
      font-weight: 600;
      font-size  : 11px;
      text-align : left;
      white-space: nowrap;
      letter-spacing: .5px;
    }
    tbody tr:nth-child(even) { background: #F8FAFC; }
    tbody tr:hover            { background: #EBF5FF; }
    tbody td {
      padding      : 9px 14px;
      border-bottom: 1px solid #F1F5F9;
      color        : #334155;
      white-space  : nowrap;
    }
    /* Kolom Tipe & Status juga pakai foreground color — bukan background */
    .td-colored { font-weight: 700; }

    .btn-reset {
      font-size    : 11px;
      padding      : 5px 13px;
      background   : transparent;
      border       : 1px solid #CBD5E1;
      border-radius: 6px;
      color        : #64748B;
      cursor       : pointer;
      float        : right;
      margin-bottom: 12px;
      transition   : all .2s;
    }
    .btn-reset:hover { background: #FEE2E2; color: #DC2626; border-color: #DC2626; }

    /* ── Footer ───────────────────────────────────────── */
    footer {
      text-align: center;
      color     : #94A3B8;
      font-size : 12px;
      padding   : 24px 16px;
    }

    @media (max-width: 500px) {
      .legend-grid { grid-template-columns: 1fr; }
      .card { padding: 20px 18px; }
      .r-status { font-size: 20px; }
    }
  </style>
</head>
<body>

<!-- ══════════════════════════════════════════════
     HEADER
══════════════════════════════════════════════ -->
<header class="site-header">
  <div class="chip">SQA Testing App</div>
  <h1>Mahasiswa Baru USTI</h1>
  <p>Prodi Teknik Informatika &nbsp;·&nbsp; Versi 2026-2 &nbsp;·&nbsp; Tanpa Database</p>
</header>

<div class="wrap">

  <!-- ══════════════════════════════════════════
       CARD UTAMA: FORM + HASIL
  ══════════════════════════════════════════ -->
  <div class="card">
    <div class="card-heading">📋 Form Entri Data Mahasiswa</div>

    <!-- FORM -->
    <form method="POST" id="mainForm" autocomplete="off">
      <label class="form-label" for="nama">Nama Calon Mahasiswa</label>
      <input
        type        ="text"
        id          ="nama"
        name        ="nama"
        class       ="form-input"
        placeholder ="Ketik nama, angka, kombinasi, atau biarkan kosong..."
        value       ="<?= htmlspecialchars($input) ?>"
        autofocus
      >
      <button type="submit" name="btnSave" id="btnSave" class="btn-save">
        SAVE
      </button>
    </form>

    <?php if ($hasil !== null): ?>
    <!-- ============================================================
         BLOK HASIL PENGUJIAN
         Semua elemen di bawah menggunakan:
           style="color: [warna foreground]"
         Background <div class="result-box"> SELALU #FFFFFF.
         Tidak ada perubahan pada background-color sama sekali.
         ============================================================ -->
    <div class="result-box" id="resultBox">

      <div class="result-eyebrow">↑ Hasil Pengujian</div>

      <!-- IKON — perubahan FOREGROUND (color) -->
      <span class="r-icon" style="color:<?= $hasil['fg'] ?>">
        <?= $hasil['ikon'] ?>
      </span>

      <!-- STATUS — perubahan FOREGROUND (color) -->
      <div class="r-status" style="color:<?= $hasil['fg'] ?>">
        <?= htmlspecialchars($hasil['status']) ?>
      </div>

      <!-- SKENARIO + TIPE — perubahan FOREGROUND (color) -->
      <div class="r-tipe" style="color:<?= $hasil['fg'] ?>">
        <?= htmlspecialchars($hasil['skenario']) ?>
        &nbsp;|&nbsp; Tipe Terdeteksi:
        <strong><?= htmlspecialchars($hasil['tipe']) ?></strong>
      </div>

      <?php if ($input !== ''): ?>
      <!-- NILAI INPUT — perubahan FOREGROUND (color) -->
      <div class="r-nilai" style="color:<?= $hasil['fg'] ?>">
        "<?= htmlspecialchars($input) ?>"
      </div>
      <?php endif; ?>

      <!-- PESAN — perubahan FOREGROUND (color) -->
      <div class="r-pesan" style="color:<?= $hasil['fg'] ?>">
        <?= htmlspecialchars($hasil['pesan']) ?>
      </div>

      <!-- META INFO — warna ini tetap abu, bukan bagian dari perubahan SQA -->
      <div class="r-meta">
        Tanggal Pengujian: <?= date('d-m-Y H:i:s') ?>
        &nbsp;·&nbsp; Skenario #<?= $hasil['no'] ?>
        <br>
        <!-- Badge penanda foreground — hanya teks & dot yang berwarna -->
        <span class="fg-badge">
          <span class="fg-swatch" style="background:<?= $hasil['fg'] ?>"></span>
          Foreground berubah ke:
          <strong style="color:<?= $hasil['fg'] ?>">
            <?= $hasil['fg_nama'] ?> (<?= $hasil['fg'] ?>)
          </strong>
          &nbsp;·&nbsp; Background tetap: <strong>#FFFFFF</strong>
        </span>
      </div>

    </div>
    <!-- /result-box -->
    <?php endif; ?>
  </div>
  <!-- /card utama -->


</div><!-- /.wrap -->

<footer>
  Mahasiswa Baru USTI &nbsp;·&nbsp; Software Quality Assurance
  &nbsp;·&nbsp; Prodi Teknik Informatika — USTI &nbsp;·&nbsp; TA. 2026
</footer>


<!-- ══════════════════════════════════════════════
     JAVASCRIPT
     - Enter key → submit form (tanpa JS reload)
     - Smooth scroll ke hasil setelah submit
══════════════════════════════════════════════ -->
<script>
/* Enter key pada input field → submit form
   PENTING: gunakan klik tombol SAVE (bukan form.submit()),
   karena form.submit() TIDAK menyertakan nama tombol "btnSave"
   ke data POST, sehingga PHP gagal mendeteksi submit dan hasil
   tidak pernah muncul. Dengan men-trigger klik tombol, nama
   "btnSave" ikut terkirim sama seperti saat tombol diklik manual. */
document.getElementById('nama').addEventListener('keydown', function (e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    document.getElementById('btnSave').click();
  }
});

<?php if ($hasil !== null): ?>
/* Auto-scroll ke blok hasil setelah submit */
window.addEventListener('DOMContentLoaded', function () {
  var box = document.getElementById('resultBox');
  if (box) {
    box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
});
<?php endif; ?>
</script>

</body>
</html>
