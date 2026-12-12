# Deploy gratis: Koyeb + Aiven MySQL

Panduan langkah demi langkah untuk menjalankan dashboard ticket ini di internet
tanpa biaya. Kombinasi yang dipakai:

- **Koyeb** — web service gratis (1 service, 512 MB RAM), deploy dari GitHub.
- **Aiven** — MySQL gratis 1 GB, permanen.

> Catatan penting: Koyeb free tier akan menidurkan service setelah tidak ada
> traffic. Permintaan pertama setelah tidur bisa lambat (~30–60 detik).

---

## 1. Siapkan database di Aiven

1. Daftar di <https://aiven.io> lalu **Create service**.
2. Pilih **MySQL**, plan **Free**, region terdekat (mis. `google-asia-southeast1`).
3. Tunggu sampai status **Running**.
4. Buka tab **Overview** → catat **Host**, **Port**, **User** (`avnadmin`), **Password**.
5. Buka tab **Databases** → buat database `ticket`.

> **TLS:** Aiven mewajibkan koneksi terenkripsi. Konfigurasi ini memakai
> `MYSQL_ATTR_SSL_VERIFY_SERVER_CERT=false`, artinya TLS tetap aktif tetapi
> sertifikat server tidak diverifikasi, sehingga `ca.pem` tidak perlu
> disertakan ke image. Cukup untuk pemakaian internal.

## 2. Push repo ke GitHub

Repo sudah di-`git init` dan di-commit. Tinggal buat repo kosong di GitHub lalu:

```bash
git remote add origin https://github.com/USERNAME/ticket.git
git branch -M main
git push -u origin main
```

## 3. Buat app di Koyeb

1. Daftar di <https://app.koyeb.com> (login dengan GitHub).
2. **Create Service** → **GitHub** → pilih repo `ticket`.
3. Builder: **Dockerfile** (path `Dockerfile`, root repo).
4. Instance: **Free**.
5. Port: **8080**, protocol **HTTP**.
6. Health check: HTTP `GET /` (opsional, boleh dikosongkan).
7. Tambahkan **Environment variables** dari `.env.koyeb.example`:

| Variable | Nilai |
|---|---|
| `APP_NAME` | `Ticket QA` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | hasil `php artisan key:generate --show` |
| `APP_URL` | domain Koyeb kamu, mis. `https://ticket-abc123.koyeb.app` |
| `APP_LOCALE` | `id` |
| `APP_FALLBACK_LOCALE` | `id` |
| `LOG_CHANNEL` | `stderr` |
| `LOG_LEVEL` | `error` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | Host dari Aiven |
| `DB_PORT` | Port dari Aiven |
| `DB_DATABASE` | `ticket` |
| `DB_USERNAME` | `avnadmin` |
| `DB_PASSWORD` | password dari Aiven |
| `MYSQL_ATTR_SSL_VERIFY_SERVER_CERT` | `false` |
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `file` |
| `QUEUE_CONNECTION` | `sync` |

8. **Deploy**.

## 4. Cek hasil

- Buka domain Koyeb — dashboard harus muncul.
- Migrasi otomatis jalan saat container start (`docker/entrypoint.sh`).
- Log bisa dilihat di Koyeb → Service → **Logs**.

## 5. Mengisi data awal (opsional)

Data seed tidak dijalankan otomatis. Untuk mengisi contoh data, jalankan
sekali dari Koyeb **Console**:

```bash
php artisan db:seed --force
```

## 6. Update aplikasi

Setiap `git push` ke `main` akan memicu deploy ulang otomatis.

---

## Batasan yang perlu diketahui

- **Disk ephemeral**: file yang diupload/di-generate hilang saat container
  restart. Export Excel/PDF diunduh langsung, jadi aman.
- **Service tidur** saat idle pada free tier.
- **512 MB RAM**: cukup untuk aplikasi ini; export PDF besar bisa lambat.
- **File bukti pengecekan** saat ini disimpan sebagai teks, bukan upload
  gambar, jadi tidak ada storage permanen yang dibutuhkan.
