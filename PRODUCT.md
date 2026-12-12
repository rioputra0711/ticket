# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Satu admin QA di kantor yang memakai laptop (1280–1440px) sepanjang hari kerja. Dia satu-satunya yang membuka aplikasi: mencatat ticket perbaikan, memindahkan status, mengisi bukti pengecekan, lalu mengunduh rekap. PIC developer tidak membuka aplikasi; mereka menerima hasil export.

## Product Purpose

Mencatat ticket perbaikan modul Neo Dexter dari permintaan sampai terbukti selesai, lalu menghasilkan rekap Excel/PDF/TXT yang dipakai di luar aplikasi. Sukses berarti admin QA bisa menemukan satu ticket, mengubah statusnya, dan menutup bukti pengecekannya dalam hitungan detik tanpa kehilangan jejak tanggal.

## Positioning

Satu baris ticket menyatukan permintaan, pengerjaan, verifikasi, dan bukti pengecekan; export-nya mengikuti persis format spreadsheet referensi kantor, sehingga rekap bisa langsung dipakai tanpa penyesuaian manual.

## Operating Context

Ruang kerja kantor, satu laptop, browser desktop. Alur harian: buka Today Ticket, cek ticket baru, ubah status, isi tanggal minta/selesai/verifikasi, isi bukti pengecekan, export per tanggal selesai untuk dilampirkan ke laporan. Bahasa kerja Indonesia; istilah tetap: Modul, Halaman / Menu, Judul Ticket, Prioritas (Tinggi/Sedang/Rendah), Status (Belum/Progress/Selesai), PIC, Bukti Pengecekan.

## Capabilities and Constraints

Fitur: daftar ticket dengan filter status/prioritas/modul/rentang tanggal dan urutan; tambah/ubah/hapus ticket; ubah status sekali klik; ubah tanggal inline di halaman detail; halaman Today Ticket; halaman Bukti Pengecekan (index, detail, isi/ubah); export Daftar Ticket (.xlsx), Bukti Pengecekan (.xlsx), Ticket Selesai per tanggal (.xlsx dan PDF checklist A4), dan export .txt per ticket; perintah import dari Excel.

Batasan yang tidak boleh berubah:
- Nama, urutan, dan isi kolom export Excel/PDF harus sama dengan file referensi kantor.
- Nomor ticket, arti status Belum/Progress/Selesai, dan prioritas Tinggi/Sedang/Rendah tetap.
- Tidak ada login; aplikasi dipakai satu orang di mesin lokal.

## Brand Commitments

Nama yang tampil: TicketBoard, untuk perbaikan modul Neo Dexter. Nada kerja: tenang, rapi, tanpa gamifikasi, tanpa ilustrasi lucu, tanpa animasi berlebihan.

## Evidence on Hand

Data ticket nyata di database aplikasi, file export referensi kantor, dan komponen Blade yang sudah berjalan di `resources/views`. Tidak ada aset merek, logo, atau foto; jangan mengarang testimoni, harga, atau klaim.

## Product Principles

- Kecepatan scan di atas ekspresi: satu ticket harus terbaca dalam satu baris.
- Status dan tanggal adalah data kerja, bukan hiasan; tampilkan dengan angka dan warna yang konsisten.
- Export adalah produk kedua: tampilan harus menjelaskan apa yang akan keluar di file.
- Sedikit klik: aksi yang sering dipakai (ubah status, buka bukti) selalu terjangkau dari daftar.
- Tenang dan presisi, bukan ramai.

## Accessibility & Inclusion

Target kontras WCAG AA untuk teks; ukuran teks kerja minimal 12px dan tidak memakai teks 10px untuk informasi penting. Aplikasi harus tetap terbaca di 1280px tanpa zoom out.
