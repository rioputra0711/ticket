---
name: TicketBoard
description: Papan ticket perbaikan modul Neo Dexter — alat kerja QA, bukan produk yang dipamerkan.
colors:
  ground: "#d3d7dc"
  shell: "rgba(255,255,255,0.28)"
  panel: "rgba(255,255,255,0.12)"
  panel-deep: "#f7f8fa"
  panel-lift: "#eceef1"
  ink: "#14161a"
  ink-soft: "#41474f"
  ink-faint: "#5b6169"
  hairline: "#d8dbe0"
  hairline-strong: "#b0b5bc"
  signal: "#1b1e23"
  signal-deep: "#0e1013"
  ember: "#3b414a"
  bottle: "#2c6b4c"
  brass: "#8a6409"
  vermilion: "#b03a26"
  slateblue: "#41627d"
typography:
  title:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "25px"
    fontWeight: 600
    lineHeight: 1.06
    letterSpacing: "-0.035em"
  heading:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "14px"
    fontWeight: 600
    lineHeight: 1.3
    letterSpacing: "-0.01em"
  body:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "12.5px"
    fontWeight: 400
    lineHeight: 1.6
    letterSpacing: "0em"
  label:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "11.5px"
    fontWeight: 600
    lineHeight: 1.2
    letterSpacing: "0.08em"
  readout:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "30px"
    fontWeight: 600
    lineHeight: 1
    letterSpacing: "-0.035em"
rounded:
  pane: "20px"
  hero: "26px"
  well: "12px"
  control: "9px"
  serial: "5px"
  cell: "3px"
  chip: "999px"
spacing:
  gutter: "12px"
  panel-x: "12px"
  panel-y: "12px"
  row-y: "10px"
components:
  button:
    backgroundColor: "rgba(255,255,255,0.58)"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    height: "34px"
    padding: "0 13px"
  button-primary:
    backgroundColor: "{colors.signal}"
    textColor: "#f3f4f6"
    rounded: "{rounded.control}"
    height: "34px"
    padding: "0 13px"
  button-plate:
    backgroundColor: "{colors.panel-deep}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    height: "34px"
    padding: "0 15px"
  panel:
    backgroundColor: "{colors.panel}"
    rounded: "{rounded.pane}"
  field:
    backgroundColor: "rgba(255,255,255,0.60)"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    height: "34px"
  chip:
    backgroundColor: "rgba(255,255,255,0.58)"
    textColor: "{colors.ink-soft}"
    rounded: "{rounded.chip}"
    height: "22px"
    padding: "0 8px"
---

# Design System: TicketBoard

## Overview

**Creative North Star: "Kaca Perak & Lensa Mengambang"**

TicketBoard adalah kaca buram di atas ruangan perak. Latarnya sapuan abu dingin — ungu pucat di kiri atas, hijau zaitun tipis di kanan bawah, putih di tengah — dengan bola hitam yang diblur dan tiga lensa kaca bening mengambang di dalamnya. Lensa itu yang memberi kedalaman: tepi terang, sisi gelap, satu titik kilau. Setiap permukaan kerja adalah selembar kaca frosted yang memotong cahaya itu.

Seluruh palet monokrom: tinta, perak, putih. Satu-satunya warna di layar adalah lampu status — merah, kuning, hijau. Itu disengaja: keadaan ticket adalah hal paling keras di ruangan, sehingga tidak ada yang bisa salah baca.

Kaca memegang bingkai; kertas memegang kata-kata. Baris ticket, baris bukti, dan semua teks verifikasi panjang duduk di slip kertas pucat yang solid, bukan di atas kaca.

Pengguna tunggalnya admin QA di laptop 1280–1440px, bekerja berjam-jam dengan teks teknis panjang. Satu keluarga huruf (Archivo), tangga ukuran rapat, angka tabular di semua tempat yang berbaris.

**Key Characteristics:**
- Ground perak: empat radial-gradient dingin + tiga lensa kaca + tiga bola hitam blur.
- Semua permukaan kerja adalah pane kaca: blur 30px, border putih 1px, satu specular streak di sudut kiri atas.
- Baris ticket dan bukti adalah slip pucat `#f7f8fa` di atas kaca.
- Aksen fungsional tunggal: graphite `#1b1e23` untuk aksi utama, nav aktif, dan fokus.
- Warna hanya untuk status: rel punch tiga sel merah / kuning / hijau.
- Semua angka memakai `tabular-nums`.

## Colors

### Primary
- **Graphite** (#1b1e23): tombol aksi utama (`Add Ticket`, `Simpan`, `Excel`, `Cari`), penanda navigasi aktif, cincin fokus, seleksi teks.
- **Graphite Deep** (#0e1013): tepi dan dasar gradien tombol primary.
- **Ember** (#3b414a): langkah terang gradien primary.

### Neutral
- **Ground** (#d3d7dc): dasar halaman. Abu dingin, bukan krem.
- **Panel** (rgba(255,255,255,0.12)): isi pane kaca.
- **Panel Deep** (#f7f8fa): slip kertas — baris ticket, serial plate, menu dropdown, item nav aktif.
- **Panel Lift** (#eceef1): kertas sekunder.
- **Ink** (#14161a) / **Ink Soft** (#41474f) / **Ink Faint** (#5b6169): tiga tingkat teks. Faint tetap lolos 4.5:1 di atas ground maupun di atas kertas.
- **Hairline** (#d8dbe0) / **Hairline Strong** (#b0b5bc): pemisah di atas kertas dan tepi kontrol.

### Tertiary (status — satu-satunya warna)
- **Vermilion** (#b03a26): Belum / prioritas tinggi / aksi destruktif.
- **Brass** (#8a6409): Progress / bukti kurang / prioritas sedang.
- **Bottle** (#2c6b4c): Selesai / ada bukti.
- **Slate Blue** (#41627d): prioritas rendah — sengaja paling tenang.

### Named Rules
**The One Colour Rule.** Di luar lampu status, tidak ada warna. Kalau sebuah elemen butuh warna untuk menarik perhatian, yang salah adalah hierarkinya, bukan paletnya.

**The Borrowed Light Rule.** Kaca tidak diberi warna latar sendiri; ia hanya memotong ground, lensa, dan bola hitam di belakangnya. Kalau sebuah panel butuh warna, itu tanda ia seharusnya kertas, bukan kaca.

## Typography

**Body Font:** Archivo (variable, 400/500/600/700), self-hosted lewat `laravel-vite-plugin` fonts; fallback `ui-sans-serif, system-ui`.

Archivo dipilih karena grotesque-nya rapat dan netral: terasa seperti huruf pada label peralatan, bukan huruf pada halaman pemasaran. Satu keluarga untuk semua peran; hierarki dibuat dari ukuran, berat, dan warna.

### Hierarchy
- **Title** (600, 25px, tracking -0.035em): judul hero di dashboard.
- **Heading** (600, 14px, tracking -0.01em): judul panel dan nama kolom bagian.
- **Body** (400, 12.5px, line-height 1.6): teks isi, nilai field, paragraf penjelasan.
- **Label** (600, 11.5px, tracking 0.08em, uppercase): nama field, nama satuan, nama kolom.
- **Readout** (600, 30px, tabular): angka besar di dashboard dan halaman today.
- **Serial** (600, 11.5px, tabular, tracking 0.03em): nomor ticket di dalam pelat kertas.

### Named Rules
**The Tabular Rule.** Semua angka yang berbaris vertikal (nomor ticket, tanggal, hitungan, kolom) memakai `font-variant-numeric: tabular-nums`. Angka proporsional hanya untuk teks berjalan.

**The No-Kicker Rule.** Tidak ada label kecil berjarak di atas judul sebagai hiasan. Label berjarak hanya boleh menamai field atau satuan.

## Layout

Sidebar 222px di kiri, header halaman di atas, konten mengalir di dalam padding 16px. Target layar 1280–1440px; di bawah 1024px sidebar disembunyikan lewat tombol dan muncul sebagai overlay.

Grid konten memakai `gap: 12px` seragam. Pane tidak pernah bersarang di dalam pane: daftar ticket dan daftar bukti adalah slip kertas terpisah di dalam pane, bukan kaca di dalam kaca. Kolom form mengikuti grid 6/12 kolom dengan jarak 10px.

Densitas tinggi tapi tidak sesak: tinggi kontrol 34px, tinggi baris daftar ~52px, padding panel 12px. Root font-size fluid (`clamp(13px, 0.3vw + 10px, 15px)`) supaya shell tidak meluber di 1280px.

## Elevation & Depth

Kedalaman dibuat dari empat hal, berurutan dari belakang:

1. **Ground** — empat radial-gradient dingin, fixed saat scroll.
2. **Orb & lensa** — `.orbs` fixed di viewport: dua bola hitam besar (blur 26px, opasitas 0.72), satu bola kecil, dan tiga lensa kaca (tepi putih, bayangan dalam, titik kilau). Lensa ditaruh sebagian di luar tepi layar supaya terbaca sebagai benda yang lewat, bukan hiasan yang ditempel.
3. **Kaca** — `backdrop-filter: blur(30px) saturate(125%)` plus gradien 163deg yang menipis ke kanan bawah.
4. **Specular & kertas** — garis cahaya 150deg dari sudut kiri atas tiap pane; slip kertas solid dengan shadow 1px dan inner highlight putih.

**Shadow Vocabulary**
- `pane-lift` (`0 34px 64px -40px rgba(20,24,30,0.55)`): semua pane kaca.
- `paper-lift` (`0 1px 2px rgba(20,24,30,0.12)` + inset highlight): slip kertas dan serial plate.
- `dropdown-lift` (`0 30px 60px -30px rgba(0,0,0,0.95)`): hanya menu dropdown aksi.

### Named Rules
**The Paper Rule.** Teks yang harus dibaca lama (penjelasan ticket, bukti pengecekan, tabel export) duduk di atas `panel-deep`, tidak pernah langsung di atas pane kaca.

**The Glass-on-Glass Rule.** Pane di atas pane memakai `.glass-pane` (lebih putih, bukan lebih transparan). Frost di atas frost tidak punya apa pun untuk diburamkan, jadi lapisan kedua harus menambah cahaya, bukan mengurangi.

**The Single Shadow Rule.** Satu pane satu shadow. Tidak ada glow, tidak ada cincin berwarna di sekitar kartu. Fokus memakai outline 2px graphite offset 2px.

## Shapes

Kaca memakai radius 20px (hero 26px) supaya tepinya menangkap cahaya seperti lembaran; kontrol memakai 9px; well 12px; serial plate 5px; sel punch 3px; chip pill penuh. Kertas tetap hampir tegak (6px) karena kertas tidak membulat. Lensa dan bola selalu bulat sempurna.

Bahasa bentuk yang berulang: **pane** (kaca bertepi cahaya), **lensa** (bola kaca di ground), **slip** (kertas pucat bertepi hairline), **rel** (tiga sel berjajar), **batang skala** (meter tersegmentasi), dan **titik** (penanda status/prioritas tanpa teks).

## Components

**Panels.** Pane kaca: border 1px `rgba(255,255,255,0.72)`, radius 20px, gradien 163deg, `backdrop-filter: blur(30px) saturate(125%)`, `pane-lift`. Judul panel 14px 600 `ink`; keterangan pendukung 12px `ink-faint`.

**Glass pane.** Varian untuk pane yang duduk di atas pane lain (mis. sidebar di dalam shell): latar lebih putih (`0.60 → 0.24 → 0.34`), bukan lebih bening.

**Hero.** Pane yang sama, tetapi lebih besar: radius 26px, dua radial sheen, gradien 158deg. Dipakai satu kali per layar — ringkasan dashboard.

**Buttons.** Kontrol 34px, radius 9px, border `hairline-strong`, latar `rgba(255,255,255,0.58)` dengan blur 14px. Hover menaikkan latar ke `0.90`. `btn-primary` memakai gradien graphite dan teks putih. `btn-plate` adalah slip pucat untuk dipakai di atas hero. `btn-danger` transparan dengan teks `vermilion`; `btn-quiet` tanpa border sampai hover.

**Serial Plate.** Nomor ticket sebagai tag kertas: latar `panel-deep`, border `hairline`, radius 5px, tinggi 22px, teks 11.5px tabular. Selalu didahului `#`.

**Punch Rail.** Tiga sel 14×18px berjarak 2px, bertepi `hairline-strong`, latar putih 72%. Setiap sel tercapai berisi blok 8×12 dengan warnanya sendiri, seperti lampu lalu lintas: sel 1 `vermilion` untuk Belum, sel 2 `brass` untuk Progress, sel 3 `bottle` untuk Selesai. Rel yang penuh tidak pernah satu warna. Seluruh rel bisa diklik untuk memindahkan status; sel yang belum aktif tetap target perpindahan.

**Chips.** Tinggi 22px, border 1px, radius pill, teks 11.5px uppercase tracking 0.05em, tidak pernah membungkus (`flex-shrink: 0`, `white-space: nowrap`). Nada: `chip-tone-vermilion` (tinggi), `chip-tone-brass` (sedang/bukti kurang), `chip-tone-bottle` (lengkap), `chip-tone-slate` (rendah). Latar chip hanya 12% dari warnanya.

**Fields.** Tinggi 34px (textarea bebas), border `hairline-strong`, radius 9px, latar putih 60%. Hover memutihkan latar; fokus memakai border graphite + cincin 3px `rgba(27,30,35,0.14)`.

**Slips (Ledger Rows).** Baris ticket dan baris bukti: slip `panel-deep`, border 1px `hairline`, radius 6px, padding 10px 12px, jarak 8px antar slip. Hover menaikkan latar ke putih. Ticket berstatus Progress mendapat tepi kiri 3px `brass` (`row-accent-progress`).

**Dashboard Readouts.** Empat pelat angka: label kapital, angka 30px tabular, satu baris keterangan. Progress memakai meter tersegmentasi (bukan ring), prioritas memakai batang skala berwarna, tujuh hari memakai sparkline graphite dengan area pudar.

**Navigation.** Sidebar pane kaca. Item aktif adalah slip `panel-deep` dengan tepi kiri 3px graphite; item pasif `ink-faint`. Hitungan di kanan item memakai tabular.

## Do's and Don'ts

### Do:
- **Do** biarkan ground perak dan lensa terlihat: pane transparan, bukan panel abu solid.
- **Do** taruh teks panjang di atas slip pucat `panel-deep`.
- **Do** pakai `.glass-pane` untuk pane di atas pane.
- **Do** tampilkan status sebagai punch rail tiga sel dan prioritas sebagai titik + chip.
- **Do** pakai `tabular-nums` pada setiap angka yang berbaris.
- **Do** jaga ukuran teks fungsional minimal 11.5px, termasuk label kapital.
- **Do** pertahankan satu hero per layar.

### Don't:
- **Don't** menambahkan gradient, glow, atau shadow selain `pane-lift`, `paper-lift`, dan `dropdown-lift`.
- **Don't** memakai latar krem/beige sebagai ground; ground tetap `#d3d7dc` dengan lensa dan bola hitam.
- **Don't** memakai warna di luar status (navy, amber UI, aksen hiasan). Aksen tunggalnya graphite.
- **Don't** menaruh kaca di dalam kaca; daftar adalah slip di dalam satu pane.
- **Don't** mengubah warna makna status: Belum `vermilion`, Progress `brass`, Selesai `bottle`.
- **Don't** mengubah format, urutan, atau nama kolom export Excel/PDF.
