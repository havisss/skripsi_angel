# Panduan Penggunaan Aplikasi Koperasi Sejahtera

Panduan ini disusun dengan bahasa yang sederhana agar mudah dipahami dan diikuti, baik oleh **Nasabah (Anggota)** maupun **Admin (Pegawai Koperasi)**. Di dalamnya juga tersedia daftar **akun contoh (data dummy)**, skenario masing-masing nasabah, serta **cara menghitung pembagian SHU** secara jelas.

---

## 1. Daftar Akun Contoh (Data Dummy)

Untuk memudahkan uji coba dan demonstrasi, aplikasi ini sudah dilengkapi dengan **1 akun Admin** dan **8 akun Nasabah** dengan berbagai kondisi yang berbeda.

**Kata sandi (password) untuk semua akun di bawah ini adalah:** `password`

### A. Akun Admin (Pegawai Koperasi)
| Nama | Email | Kata Sandi | Peran | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Administrator Koperasi** | `admin@koperasi.com` | `password` | Admin | Pengelola utama koperasi |

### B. Akun Nasabah (8 Kasus Berbeda)
| No | Nama Nasabah | Email | Kata Sandi | Status Akun | Total Tabungan | Status Pinjaman / Kredit | Tujuan Kasus Contoh |
| :-: | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | **Andi Pratama** | `andi@koperasi.com` | `password` | Aktif | Rp 10.000.000 | **Sudah Lunas** — Pinjaman Rp 15 juta (24 dari 24 cicilan lunas) | Contoh nasabah dengan **SHU paling besar** karena tabungan besar dan rajin berkredit hingga lunas. |
| 2 | **Dewi Lestari** | `dewi@koperasi.com` | `password` | Aktif | Rp 10.000.000 | **Tidak Meminjam** | **Pembanding langsung dengan Andi.** Tabungannya sama-sama Rp 10 juta, tetapi tidak mengambil kredit sehingga SHU-nya lebih kecil dari Andi. |
| 3 | **Budi Santoso** | `budi@koperasi.com` | `password` | Aktif | Rp 5.000.000 | **Sedang Berjalan** — Pinjaman Rp 8 juta (6 dari 12 cicilan lunas) | Cicilan ke-7 sudah mengunggah bukti bayar dan ada setoran simpanan sukarela Rp 500 ribu yang menunggu dicek. **Cocok untuk demo verifikasi pembayaran oleh Admin.** |
| 4 | **Citra Dewi** | `citra@koperasi.com` | `password` | Aktif | Rp 2.000.000 | **Sedang Berjalan** — Pinjaman Rp 5 juta (4 dari 12 cicilan lunas) | Contoh nasabah dengan **tabungan kecil tetapi ikut meminjam**. Hasil SHU-nya lebih besar daripada nasabah tanpa kredit yang tabungannya sedikit lebih banyak. |
| 5 | **Gita Maharani** | `gita@koperasi.com` | `password` | Aktif | Rp 2.500.000 | **Ditolak** — Pengajuan Rp 20 juta ditolak Admin | Contoh nasabah yang pengajuan pinjamannya ditolak lengkap dengan alasan penolakan. Tidak mendapat bagian jasa pinjaman SHU. |
| 6 | **Fajar Nugroho** | `fajar@koperasi.com` | `password` | Aktif | Rp 2.000.000 | **Menunggu Persetujuan** — Pengajuan Rp 6 juta | Belum punya jadwal cicilan dan belum dihitung sebagai peminjam di SHU. **Cocok untuk demo persetujuan atau penolakan pinjaman oleh Admin.** |
| 7 | **Eko Wijaya** | `eko@koperasi.com` | `password` | Aktif | Rp 1.500.000 | **Tidak Meminjam** | Contoh nasabah aktif dengan **SHU paling kecil** karena tabungan paling kecil dan tidak mengambil kredit. |
| 8 | **Hendra Kusuma** | `hendra@koperasi.com` | `password` | **Belum Aktif** | Rp 0 | **Belum Diverifikasi** | Contoh pendaftar baru yang belum disetujui Admin. Belum bisa masuk ke aplikasi dan **belum ikut menerima SHU** sampai diaktifkan oleh Admin. |

### C. Pilihan Paket Pinjaman yang Tersedia
| Nama Paket | Batas Pinjaman | Lama Cicilan | Bunga per Bulan | Biaya Admin | Biaya Asuransi | Potongan Simpanan Wajib |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: |
| **Paket 1** | Rp 1.000.000 – Rp 9.999.999 | 12 bulan | 1% tetap | 2% | 1% | Rp 300.000 |
| **Paket 2** | Rp 10.000.000 – Rp 25.000.000 | 24 bulan | 0,5% tetap | 2% | 1% | Rp 300.000 |

---

## 2. Cara Menggunakan Aplikasi dari Sisi Nasabah

### A. Mendaftar Menjadi Anggota Baru
1. Buka halaman utama aplikasi, lalu pilih menu **Daftar / Register**.
2. Lengkapi data diri: **Nama Lengkap**, **Email**, **Kata Sandi**, **Nama Bank**, dan **Nomor Rekening**.
3. Unggah **Foto KTP** dan **Bukti Transfer Simpanan Awal**.
4. Klik tombol **Daftar**.
5. Setelah mendaftar, akun masih berstatus **Menunggu Verifikasi Admin**. Nasabah baru bisa masuk setelah Admin memeriksa bukti pembayaran dan mengaktifkan akunnya.

### B. Masuk ke Aplikasi (Login)
1. Buka halaman **Login**.
2. Pilih jenis akun **Nasabah**.
3. Masukkan email dan kata sandi (misalnya `budi@koperasi.com` dengan kata sandi `password`).
4. Klik **Masuk**. Jika akun sudah aktif, nasabah langsung diarahkan ke halaman **Dashboard**.

### C. Fitur-Fitur di Halaman Nasabah
1. **Dashboard (Halaman Utama)**
   - Menampilkan ringkasan saldo **Simpanan Pokok**, **Simpanan Wajib**, dan **Simpanan Sukarela**, serta informasi pinjaman yang sedang berjalan.
2. **Simpanan Online**
   - Menampilkan seluruh riwayat setoran simpanan dan catatan penerimaan SHU.
   - **Cara setor simpanan baru:** pilih jenis simpanan (**Simpanan Wajib** atau **Simpanan Sukarela**), masukkan nominal minimal Rp 10.000, unggah foto bukti transfer, lalu kirim. Saldo akan otomatis bertambah setelah disetujui oleh Admin.
3. **Pengajuan Pinjaman**
   - Menu ini bisa digunakan jika nasabah tidak sedang memiliki pinjaman yang masih berjalan atau menunggu persetujuan.
   - Masukkan jumlah pinjaman yang diinginkan (antara Rp 1.000.000 sampai Rp 25.000.000). Sistem otomatis memilihkan paket yang sesuai beserta rincian potongan dan jumlah uang yang akan diterima bersih.
   - Isi nomor rekening pencairan, unggah foto **KTP** (wajib) serta **STNK/BPKB** (jika ada), setujui syarat dan ketentuan, lalu kirim pengajuan.
4. **Detail Pinjaman & Pembayaran Cicilan**
   - Menampilkan riwayat pengajuan pinjaman beserta statusnya (**Menunggu**, **Disetujui**, **Ditolak**, atau **Lunas**).
   - Klik detail pinjaman untuk melihat daftar cicilan setiap bulan beserta tanggal jatuh temponya.
   - **Cara membayar cicilan:** pada cicilan yang belum dibayar, unggah foto bukti pembayaran lalu klik kirim. Setelah Admin menyetujuinya, status cicilan berubah menjadi **Lunas**.
5. **Kelola Akun & Notifikasi**
   - Menu **Kelola Akun** digunakan untuk memperbarui profil, foto profil, atau mengganti kata sandi.
   - Ikon **lonceng di pojok kanan atas** menampilkan pemberitahuan setiap kali pengajuan simpanan, pinjaman, atau cicilan disetujui maupun ditolak oleh Admin.

---

## 3. Cara Menggunakan Aplikasi dari Sisi Admin

### A. Masuk sebagai Admin
1. Buka halaman **Login**.
2. Pilih jenis akun **Admin**.
3. Masukkan email `admin@koperasi.com` dan kata sandi `password`, lalu klik **Masuk**.

### B. Fitur-Fitur di Halaman Admin
1. **Admin Dashboard**
   - Menampilkan ringkasan kondisi koperasi secara menyeluruh, seperti jumlah anggota, total simpanan, pinjaman berjalan, dan pengajuan yang perlu diproses.
2. **Data Anggota**
   - Menampilkan daftar seluruh nasabah beserta detail tabungan dan riwayat pinjamannya.
   - **Cara mengaktifkan pendaftar baru (contoh: Hendra Kusuma):** klik tombol **Aktifkan** pada nasabah yang masih belum aktif. Begitu diaktifkan untuk pertama kalinya, sistem otomatis menambahkan **Simpanan Pokok Rp 500.000** dan **Simpanan Wajib Rp 500.000** ke saldo nasabah tersebut.
3. **Verifikasi Payment (Verifikasi Pembayaran)**
   - **Verifikasi Simpanan (contoh: setoran Rp 500.000 milik Budi Santoso):** lihat foto bukti transfer, lalu klik **Setujui** agar saldo nasabah bertambah otomatis, atau klik **Tolak** jika bukti tidak sesuai.
   - **Verifikasi Cicilan (contoh: cicilan ke-7 milik Budi Santoso):** periksa bukti bayar cicilan, lalu klik **Setujui**. Jika semua cicilan sudah terbayar, status pinjaman nasabah otomatis berubah menjadi **Lunas**. Jika ditolak, nasabah diminta mengunggah ulang bukti bayar.
4. **Kelola Pinjaman**
   - Menampilkan daftar pengajuan pinjaman nasabah (contoh: pengajuan Rp 6.000.000 milik **Fajar Nugroho**).
   - Jika Admin klik **Setujui**: pinjaman aktif, potongan simpanan wajib Rp 300.000 langsung masuk ke saldo simpanan wajib nasabah, dan jadwal cicilan bulanan langsung dibuatkan otomatis oleh sistem.
   - Jika Admin klik **Tolak**: Admin wajib menuliskan alasan penolakan agar nasabah tahu penyebabnya.
5. **Master Paket**
   - Digunakan untuk menambah, mengatur, mengaktifkan, atau menonaktifkan pilihan paket pinjaman (batas pinjaman, lama cicilan, bunga, biaya admin, asuransi, dan potongan simpanan wajib).
6. **Pegawai**
   - Menampilkan daftar pegawai/admin koperasi serta formulir untuk menambahkan akun pegawai baru.
7. **Laporan & Export**
   - Menampilkan ringkasan laporan keuangan koperasi dan menyediakan tombol unduh **Laporan Pinjaman** serta **Laporan Simpanan** dalam format file Excel (CSV).
8. **Kelola SHU**
   - Mengatur persentase pembagian pendapatan koperasi (Gaji Karyawan, Biaya Pendidikan, dan SHU Nasabah) serta persentase pecahan SHU Nasabah (**Jasa Simpanan** dan **Jasa Pinjaman**).
   - Melihat pendapatan periode berjalan yang belum dibagi dan tabel **Simulasi Pembagian SHU Per Nasabah** secara langsung.
   - Menekan tombol **Tutup Buku & Bagikan SHU** untuk membagikan SHU ke seluruh nasabah aktif dan menyimpan riwayat tutup buku.

---

## 4. Cara Hitung Pembagian SHU (Sisa Hasil Usaha)

### A. Dari Mana Pendapatan Koperasi Berasal?
Pendapatan koperasi pada periode berjalan dihitung dari dua sumber yang belum pernah dibagikan sebelumnya:
1. **Total Bunga Cicilan yang Sudah Dibayar** oleh para peminjam.
2. **Total Biaya Administrasi Pinjaman** (2% dari jumlah pinjaman yang sudah disetujui/lunas).

**Total Pendapatan = Total Bunga Terbayar + Total Biaya Administrasi**

### B. Pembagian Utama Pendapatan Koperasi (Total 100%)
Secara bawaan (bisa diubah oleh Admin di menu Kelola SHU):
- **Gaji Karyawan:** 30% dari Total Pendapatan
- **Biaya Pendidikan:** 20% dari Total Pendapatan
- **SHU Nasabah:** **50% dari Total Pendapatan**

### C. Bagaimana Porsi 50% SHU Nasabah Dibagikan ke Tiap Orang?
Agar pembagiannya adil sesuai prinsip koperasi, porsi **50% SHU Nasabah** dipecah lagi menjadi **2 bagian**:

1. **Jasa Simpanan — 60% dari porsi SHU Nasabah**
   - Diterima oleh **semua nasabah aktif** sesuai besar tabungannya (gabungan Simpanan Pokok + Simpanan Wajib + Simpanan Sukarela).
   - Semakin besar tabungannya, semakin besar Jasa Simpanan yang diterima.
   - **Cara hitungnya:**
     > `(Total Tabungan Nasabah ÷ Total Tabungan Semua Nasabah Aktif) × Dana Jasa Simpanan`

2. **Jasa Pinjaman — 40% dari porsi SHU Nasabah**
   - **Hanya diterima oleh nasabah yang mengambil kredit/pinjaman** (dan sudah berkontribusi membayar biaya admin atau bunga cicilan).
   - Nasabah yang tidak meminjam mendapat **Rp 0** untuk bagian ini.
   - **Cara hitungnya:**
     > `(Kontribusi Kredit Nasabah ÷ Total Kontribusi Kredit Semua Nasabah) × Dana Jasa Pinjaman`
     *(Kontribusi Kredit = Total bunga cicilan yang sudah dibayar + biaya administrasi pinjaman milik nasabah tersebut.)*

3. **Total SHU yang Diterima Tiap Nasabah:**
   > `Total SHU Nasabah = Jasa Simpanan + Jasa Pinjaman`

*(Catatan: apabila pada suatu periode tidak ada satu pun nasabah yang mengambil pinjaman, maka seluruh dana SHU Nasabah otomatis dibagikan lewat Jasa Simpanan.)*

---

### D. Contoh Hitungan Nyata dari Data Dummy Saat Ini

#### 1. Pendapatan Koperasi Periode Berjalan
- **Andi Pratama** (pinjaman Rp 15 juta, 24 cicilan lunas): Biaya admin Rp 300.000 + Bunga 24 bulan Rp 1.800.000 = **Rp 2.100.000**
- **Budi Santoso** (pinjaman Rp 8 juta, 6 cicilan lunas): Biaya admin Rp 160.000 + Bunga 6 bulan Rp 480.000 = **Rp 640.000**
- **Citra Dewi** (pinjaman Rp 5 juta, 4 cicilan lunas): Biaya admin Rp 100.000 + Bunga 4 bulan Rp 200.000 = **Rp 300.000**
- **Total Pendapatan Koperasi** = Rp 2.100.000 + Rp 640.000 + Rp 300.000 = **Rp 3.040.000**

#### 2. Alokasi Rupiah
- **Gaji Karyawan (30%)** = **Rp 912.000**
- **Biaya Pendidikan (20%)** = **Rp 608.000**
- **SHU Nasabah (50%)** = **Rp 1.520.000**, dibagi menjadi:
  - **Dana Jasa Simpanan (60%)** = 60% × Rp 1.520.000 = **Rp 912.000**
  - **Dana Jasa Pinjaman (40%)** = 40% × Rp 1.520.000 = **Rp 608.000**

#### 3. Rincian SHU yang Diterima Masing-Masing Nasabah
*(Total Tabungan 7 Nasabah Aktif = **Rp 33.000.000** | Total Kontribusi Kredit = **Rp 3.040.000**)*

| Nama Nasabah | Ambil Kredit? | Total Tabungan | Kontribusi Kredit | Jasa Simpanan (60%) | Jasa Pinjaman (40%) | **Total SHU Diterima** |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **Andi Pratama** | Ya (Lunas) | Rp 10.000.000 | Rp 2.100.000 | Rp 276.364 | Rp 420.000 | **Rp 696.364** |
| **Dewi Lestari** | Tidak | Rp 10.000.000 | Rp 0 | Rp 276.364 | Rp 0 | **Rp 276.364** |
| **Budi Santoso** | Ya (Aktif) | Rp 5.000.000 | Rp 640.000 | Rp 138.182 | Rp 128.000 | **Rp 266.182** |
| **Citra Dewi** | Ya (Aktif) | Rp 2.000.000 | Rp 300.000 | Rp 55.273 | Rp 60.000 | **Rp 115.273** |
| **Gita Maharani** | Tidak *(Ditolak)* | Rp 2.500.000 | Rp 0 | Rp 69.091 | Rp 0 | **Rp 69.091** |
| **Fajar Nugroho** | Tidak *(Menunggu)* | Rp 2.000.000 | Rp 0 | Rp 55.273 | Rp 0 | **Rp 55.273** |
| **Eko Wijaya** | Tidak | Rp 1.500.000 | Rp 0 | Rp 41.455 | Rp 0 | **Rp 41.455** |
| **Total Semua** | — | **Rp 33.000.000** | **Rp 3.040.000** | **Rp 912.000** | **Rp 608.000** | **Rp 1.520.000** |

> **Kenapa Hendra Kusuma tidak ada di tabel?** Karena status pendaftarannya masih **Belum Aktif** (menunggu verifikasi Admin).

#### 4. Perbandingan Penting yang Mudah Dijelaskan saat Presentasi
- **Andi Pratama vs Dewi Lestari:** Keduanya punya tabungan **sama persis (Rp 10 juta)**, sehingga **Jasa Simpanannya sama (Rp 276.364)**. Namun karena Andi ikut berkredit sedangkan Dewi tidak, Andi mendapat tambahan **Jasa Pinjaman Rp 420.000** sehingga total SHU Andi (**Rp 696.364**) jauh lebih tinggi dari Dewi (**Rp 276.364**).
- **Citra Dewi vs Gita Maharani:** Tabungan Citra (Rp 2 juta) sedikit lebih kecil dari Gita (Rp 2,5 juta), tetapi karena Citra aktif berkredit sedangkan pinjaman Gita ditolak, total SHU Citra (**Rp 115.273**) lebih tinggi dibandingkan Gita (**Rp 69.091**).
- **Jumlahnya Pas 100%:** Jika total SHU seluruh nasabah dijumlahkan, hasilnya tepat **Rp 1.520.000**, sesuai porsi 50% SHU Nasabah.

---

## 5. Urutan Praktis untuk Demo / Presentasi Aplikasi

Agar presentasi berjalan lancar dan semua fitur terlihat jelas, kamu bisa mengikuti urutan ini:

1. **Coba masuk dengan akun `hendra@koperasi.com`** → tunjukkan bahwa pendaftar baru belum bisa masuk sebelum disetujui Admin.
2. **Masuk sebagai Nasabah (`budi@koperasi.com`)** → tunjukkan tampilan Dashboard, daftar tabungan (ada 1 setoran menunggu verifikasi), dan jadwal cicilan pinjaman aktif.
3. **Keluar, lalu masuk sebagai Admin (`admin@koperasi.com`)**:
   - Buka **Data Anggota** → aktifkan akun **Hendra Kusuma** (saldo simpanan pokok & wajib awal langsung terisi otomatis).
   - Buka **Verifikasi Payment** → setujui setoran simpanan sukarela dan cicilan ke-7 milik **Budi Santoso**.
   - Buka **Kelola Pinjaman** → setujui pengajuan pinjaman **Fajar Nugroho** (jadwal cicilan 12 bulan langsung muncul otomatis).
   - Buka **Kelola SHU** → perlihatkan tabel **Simulasi Pembagian SHU Per Nasabah**, jelaskan perbandingan **Andi vs Dewi**, lalu klik **Tutup Buku & Bagikan SHU**.
4. **Masuk lagi sebagai `andi@koperasi.com`** → buka menu **Simpanan Online** untuk memperlihatkan riwayat penerimaan SHU yang sudah masuk lengkap dengan rincian Jasa Simpanan dan Jasa Pinjamannya.
