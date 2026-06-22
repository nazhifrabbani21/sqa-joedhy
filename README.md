# Paket Konfigurasi SQA — Mahasiswa Baru USTI

Paket ini berisi semua file konfigurasi untuk mendukung pengujian sesuai
format Project Akhir SQA (Black Box, White Box, Tools SQA = Trello,
CI/CD = Jenkins).

## Daftar File

| File                          | Fungsi                                                              |
|--------------------------------|----------------------------------------------------------------------|
| `test_whitebox.php`            | Script White Box Testing — branch coverage fungsi `deteksiInput()`  |
| `Jenkinsfile`                  | Pipeline CI/CD: Checkout → Lint → White Box Test → Gate Black Box → Deploy |
| `docker-compose.yml`           | Menjalankan Jenkins secara lokal via Docker                         |
| `trello-board-template.json`   | Struktur board Trello (list & card) untuk tracking pengujian        |
| `setup-trello-board.sh`        | Script otomatis membuat board Trello dari template JSON via API     |

## 1. White Box Testing

Letakkan `test_whitebox.php` satu folder dengan `mahasiswa_baru_usti2.php`, lalu jalankan:

```bash
php test_whitebox.php
```

Output akan menunjukkan hasil pengujian 4 branch (kosong, huruf, angka, kombinasi) beserta status LULUS/GAGAL dan persentase branch coverage. Screenshot output ini untuk laporan bagian D.3.

## 2. Black Box Testing

Tidak perlu file konfigurasi tambahan — jalankan aplikasi lalu uji manual 4 skenario lewat browser sesuai tabel di Format PROJECT UAS (Karakter+Enter, Number+Enter, Karakter+Number+Klik SAVE, Kosong+Klik SAVE). Gunakan board Trello (lihat poin 4) untuk mencatat status tiap skenario.

```bash
php -S localhost:8080
# buka http://localhost:8080/mahasiswa_baru_usti2.php
```

## 3. CI/CD dengan Jenkins

1. Jalankan Jenkins secara lokal:
   ```bash
   docker compose up -d
   ```
2. Buka `http://localhost:8080`, ambil password awal:
   ```bash
   docker exec jenkins-sqa-usti cat /var/jenkins_home/secrets/initialAdminPassword
   ```
3. Selesaikan wizard setup, install plugin **Git** dan **Pipeline**.
4. Buat Job baru → tipe **Pipeline** → pilih **Pipeline script from SCM** → arahkan ke repository yang berisi `Jenkinsfile`, `mahasiswa_baru_usti2.php`, dan `test_whitebox.php`.
5. Jalankan **Build Now**. Pipeline akan otomatis: cek sintaks PHP → jalankan white box test → minta approval manual (setelah black box selesai) → deploy.
6. Screenshot dashboard, console output tiap stage, dan status build untuk laporan bagian C.

## 4. Tools SQA: Trello

**Opsi A — Manual:** buka `trello-board-template.json`, lalu buat board, list, dan card di Trello secara manual mengikuti strukturnya (6 list: Backlog, To Test, In Progress, Passed, Failed, Done).

**Opsi B — Otomatis via API:**
1. Install `jq` (`sudo apt install jq`) jika belum ada.
2. Dapatkan API Key & Token di `https://trello.com/app-key`.
3. Jalankan:
   ```bash
   chmod +x setup-trello-board.sh
   ./setup-trello-board.sh API_KEY TOKEN
   ```
4. Script akan otomatis membuat board lengkap dengan 6 list dan seluruh card skenario pengujian. Buka link board yang muncul di akhir output.

Setelah board terbentuk, pindahkan card dari **To Test** → **Testing In Progress** → **Passed**/**Failed** → **Done** sambil melampirkan screenshot bukti pengujian di tiap card. Screenshot board ini untuk laporan bagian B (Tools SQA).
