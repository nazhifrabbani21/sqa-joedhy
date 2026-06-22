<?php
/**
 * ==================================================================
 * WHITE BOX TESTING — Branch Coverage
 * Target   : fungsi deteksiInput() pada mahasiswa_baru_usti2.php
 * Tujuan   : Menguji seluruh percabangan logis (branch) di dalam
 *            fungsi tanpa melalui antarmuka browser (akses langsung
 *            ke source code & jalur logikanya).
 *
 * Letakkan file ini SATU FOLDER dengan mahasiswa_baru_usti2.php
 *
 * Cara menjalankan:
 *   php test_whitebox.php
 * ==================================================================
 */

// Variabel server minimal agar file utama tidak error saat di-require
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['PHP_SELF']       = 'mahasiswa_baru_usti2.php';

// Redam output HTML dari file utama — kita hanya butuh definisi
// fungsi deteksiInput(), bukan halamannya.
ob_start();
require __DIR__ . '/mahasiswa_baru_usti2.php';
ob_end_clean();

if (!function_exists('deteksiInput')) {
    echo "GAGAL: fungsi deteksiInput() tidak ditemukan.\n";
    exit(1);
}

/* ── Test case — mencakup ke-4 branch / skenario sekaligus ──────── */
$testCases = [
    [
        'input'            => 'Ahmad Budiman',
        'expected_tipe'    => 'Karakter',
        'expected_status'  => 'BERHASIL',
        'branch'           => 'Branch 2 — preg_match(huruf & spasi)',
    ],
    [
        'input'            => '202612345',
        'expected_tipe'    => 'Number',
        'expected_status'  => 'BERHASIL',
        'branch'           => 'Branch 3 — preg_match(angka)',
    ],
    [
        'input'            => 'Budi123',
        'expected_tipe'    => 'Karakter + Number',
        'expected_status'  => 'BERHASIL',
        'branch'           => 'Branch 4 — default (kombinasi)',
    ],
    [
        'input'            => '',
        'expected_tipe'    => 'Kosong',
        'expected_status'  => 'GAGAL',
        'branch'           => 'Branch 1 — nilai === "" ',
    ],
];

$pass = 0;
$fail = 0;

echo str_repeat('=', 72) . "\n";
echo "WHITE BOX TESTING — Branch Coverage deteksiInput()\n";
echo "Aplikasi: Mahasiswa Baru USTI\n";
echo str_repeat('=', 72) . "\n\n";

foreach ($testCases as $i => $tc) {
    $hasil = deteksiInput($tc['input']);

    $tipeOk   = $hasil['tipe']   === $tc['expected_tipe'];
    $statusOk = $hasil['status'] === $tc['expected_status'];
    $lulus    = $tipeOk && $statusOk;

    $lulus ? $pass++ : $fail++;

    printf(
        "Test #%d [%s]\n" .
        "  Branch diuji     : %s\n" .
        "  Input             : %s\n" .
        "  Tipe diharapkan   : %-20s | Tipe aktual   : %s\n" .
        "  Status diharapkan : %-20s | Status aktual : %s\n" .
        "  Kesimpulan        : %s\n\n",
        $i + 1,
        $lulus ? 'LULUS' : 'GAGAL',
        $tc['branch'],
        $tc['input'] === '' ? '(kosong)' : $tc['input'],
        $tc['expected_tipe'],
        $hasil['tipe'],
        $tc['expected_status'],
        $hasil['status'],
        $lulus ? '✓ Branch berjalan sesuai logika yang diharapkan'
               : '✗ Branch TIDAK sesuai — periksa kembali kode'
    );
}

echo str_repeat('-', 72) . "\n";
echo "Total Test Case   : " . count($testCases) . "\n";
echo "Lulus             : $pass\n";
echo "Gagal             : $fail\n";
echo "Branch Coverage   : " . count($testCases) . "/4 branch (100%)\n";
echo str_repeat('=', 72) . "\n";

exit($fail > 0 ? 1 : 0);
