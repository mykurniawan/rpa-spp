# Catatan Cek Ulang Laporan

## Bab II (Deskripsi Organisasi)

Isi di bawah berasal dari data PDF (`rpa-spp2.pdf`) dan ditulis apa adanya. Perlu dikonfirmasi.

- [ ] **1. Alamat ada dua versi.** Subbab 2.1 menulis "Jl. Selat Sunda VIII D9 - 20", subbab 2.2 menulis "Jl. Selat Sunda VIII No.27". Tentukan yang benar.
- [ ] **2. Email.** Isinya `mialhudamalang.sch.id`, yang merupakan alamat website, bukan email. Isi alamat email yang benar atau ganti labelnya menjadi "Website".
- [ ] **3. Jabatan pimpinan.** Identitas menyebut "Kepala Madrasah", struktur organisasi dan Tabel 2.1 menyebut "Kepala Sekolah". Samakan.
- [ ] **4. Peran pengguna sistem tidak muncul.** Kepala TU, Petugas Administrasi, Petugas TU, dan Staff Keuangan Yayasan tidak dijelaskan di struktur maupun lingkungan organisasi. Jelaskan hubungannya dengan 5 pengguna di Bab I.
- [ ] **5. Alur pembayaran.** Subbab 2.2 menyebut wali datang langsung membawa kartu pembayaran. Pertegas bahwa itu kondisi saat ini, sedangkan sistem baru memakai unggah bukti bayar.

## Bab III (Metode Pengembangan)

Bagian bersorotan **biru muda** di Word perlu diisi atau dikonfirmasi, lalu sorotannya dihapus.

- [ ] **Alat:** konfirmasi Visual Studio Code dan Draw.io memang dipakai.
- [ ] **Wawancara:** sebutkan pihak yang diwawancarai. Hapus bila tidak dilakukan.
- [ ] **Observasi:** konfirmasi memang dilakukan.
- [ ] **Metode:** konfirmasi model Agile dan teknik SDLC memang yang dipakai (diambil dari template).
- [ ] **Sitasi** Ramadhan dkk. (2023) dan gambar "Francis Mbunya, PhD" berasal dari template. Pastikan ada di Daftar Pustaka.

### Backlog (dihapus sementara dari 3.1)

- [ ] Kalau backlog akan dimasukkan lagi, siapkan tanggal analisis, perancangan, pengujian, dan demo. Tambahkan juga kalimat pengantarnya di 3.1.

Tanggal pengkodean dari riwayat commit git (perkiraan):

| Pekerjaan | Mulai | Selesai |
|---|---|---|
| Halaman awal wali murid dan templat | 28/10/2025 | 29/10/2025 |
| Kelola data siswa | 05/11/2025 | 06/11/2025 |
| Kelola akun wali murid | 11/11/2025 | 12/11/2025 |
| Pembayaran SPP dan unggah kwitansi | 15/11/2025 | 13/12/2025 |
| Login dan logout multiperan | 17/11/2025 | 18/11/2025 |
| Dashboard Kepala TU dan ACC pembayaran | 04/12/2025 | 10/12/2025 |
| Cetak laporan pembayaran | 13/12/2025 | 13/12/2025 |
| Pilihan siswa per kelas (AJAX) | 15/12/2025 | 15/12/2025 |
| Unggah report SPP dan halaman Staff Keuangan | 23/12/2025 | 29/12/2025 |
| Penyempurnaan halaman report | 08/01/2026 | 13/01/2026 |
| Fitur tolak pembayaran (commit 99f962b) | 24/11/2026 | 24/11/2026 |

## Bab IV (Analisis Sistem Informasi)

Berkas terbaru: `template_bab4_revisi2.docx` (pengganti `template_bab4_revisi.docx`). Sumber: `bab4.pdf`, disesuaikan dengan kode dan struktur tabel `db_spp_rpa`.

Diagram sudah dicocokkan dengan aplikasi pada 02/12/2026 dengan login tiap peran. Yang diperbaiki: Gambar 4.9, 4.10, 4.14, 4.15, 4.17, 4.22, dan penjelasannya.

- [ ] **Keringanan SPP** hanya ditulis sebagai proses sistem saat ini (4.1). Event table dan diagram sistem baru tidak memuatnya karena fiturnya tidak ada di project (sejalan dengan Batasan Masalah 1.6).
- [ ] **Ketentuan keringanan** belum mencakup semua kondisi, misalnya pendapatan Rp1–2 juta dengan 1 anak, atau di bawah Rp1 juta tanpa PHK. Batas Rp2 juta juga masuk dua kelompok. Konfirmasi ke sekolah.
- [ ] **Tugas organisasi** di 4.3.1 (Staff Keuangan membuat laporan bulanan dan transaksi harian, Petugas TU membantu pencatatan) berasal dari PDF dan bukan fitur sistem. Konfirmasi.
- [ ] **Diagram aktivitas sistem saat ini** (Gambar 4.1) saya susun dari uraian teks di PDF. Cek urutannya.
- [ ] **ERD dan DFD** di PDF berada di bawah UML. Di laporan saya jadikan subbab 4.3.6 dan 4.3.7 karena keduanya bukan bagian UML.
- [ ] **ERD** mengikuti database asli: `t_petugas_tu`, `t_staff_keu_yys`, dan `t_report_spp` tidak punya relasi.
- [ ] **Sitasi** Nasiri dkk. (2021), Kusnadi & Supiandi (2020), Pressman (2014), Kundu & Samanta (2009) berasal dari template. Pastikan ada di Daftar Pustaka.
- [ ] **Subbab 1.7** menyebut use case, activity diagram, dan ERD disajikan di Bab III, padahal ada di Bab IV. Perlu diperbaiki.

## Bug aplikasi (hasil uji 02/12/2026, yang belum dicentang belum diperbaiki)

Diagram yang menyangkut bug nomor 3 sampai 5 menggambarkan perilaku aplikasi saat ini. Kalau bugnya diperbaiki, diagramnya perlu disesuaikan lagi.

- [x] **1. Password wali rusak saat akun diubah.** Sudah diperbaiki dan diuji (commit 99f962b, 02/12/2026): kotak password kosong, dan hanya diganti bila diisi. Akun yang telanjur rusak karena pernah diubah sebelum perbaikan perlu diisi password baru lewat menu ubah akun wali.
- [x] **2. Bukti bayar PDF tidak tampil.** Sudah diperbaiki dan diuji (commit 99f962b, 02/12/2026): halaman ACC dan riwayat wali menampilkan PDF beserta tombol buka di tab baru. Di riwayat, bukti PDF ditandai label "PDF", sehingga kalimat "gambar kwitansi" di Gambar 4.10 bisa diganti "kwitansi".
- [ ] **3. Berkas salah ditolak tanpa pesan** pada pembayaran SPP dan unggah report (Gambar 4.9, 4.17, 4.22).
- [ ] **4. Tombol "Detail" di riwayat pembayaran** membuka jendela kosong. Detail hanya muncul lewat gambar kwitansi (Gambar 4.10).
- [ ] **5. Ubah akun wali tidak memberi pesan berhasil** (Gambar 4.14).
- [ ] **6. Jenis kelamin tidak terpilih** di form ubah siswa dan wali karena beda huruf besar ("Laki-laki" dan "Laki-Laki").
- [ ] **7. Pesan hapus akun wali** berbunyi "Data siswa berhasil dihapus".
- [ ] **8. Hapus akun wali ikut menghapus riwayat pembayarannya**, padahal konfirmasinya tidak menyebut hal itu.
- [ ] **9. Laporan cetak tidak memuat nominal** pembayaran.
- [ ] **10. Keamanan:** password petugas dan staff disimpan tanpa enkripsi; di folder `proses/` hanya validasi pembayaran yang memeriksa sesi dan peran, sedangkan input, ubah, hapus, pembayaran, dan unggah report tidak; halaman cetak bisa dibuka tanpa login.
- [ ] **11. Kecil:** `tgl_validasi` sudah terisi saat masih Pending; halaman riwayat menampilkan teks debug `SESSION id_wali`; judul halaman ubah wali tertulis "Edit Siswa".

## Umum

- [ ] Di Word tekan `Ctrl+A` lalu `F9` untuk memperbarui Daftar Isi, Daftar Gambar, dan Daftar Tabel.
- [ ] Putuskan apakah sorotan kuning pada judul "BAB I", "Ruang Lingkup", "Batasan Masalah", dan "BAB II" perlu dihapus.
- [ ] Judul Bab V memuat kata "DATABASE", sedangkan di Organisasi Laporan (1.7) tidak. Samakan.
