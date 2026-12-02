# BAB I PENDAHULUAN (Revisi: Rumusan Masalah s.d. Organisasi Laporan)

> Latar Belakang (1.1) tidak diubah. Penomoran pada draf lama tertulis "2.x" di dalam Bab I; di sini dikoreksi menjadi "1.x".

## 1.2 Rumusan Masalah

Berdasarkan latar belakang di atas, maka dapat dirumuskan masalah utama, yaitu bagaimana menerapkan sistem informasi pembayaran sumbangan pembinaan pendidikan (SPP) di sekolah MI Al Huda Kota Malang berbasis web. Rumusan tersebut dijabarkan ke dalam pertanyaan berikut:

1. Bagaimana merancang sistem yang memungkinkan wali murid membayar SPP secara non-tunai, mengunggah bukti pembayaran, dan memantau riwayat serta status pembayarannya?
2. Bagaimana mengelola data siswa dan akun wali murid secara terstruktur oleh petugas administrasi dan petugas tata usaha?
3. Bagaimana proses validasi bukti pembayaran oleh Kepala Tata Usaha dan pencetakan laporan pembayaran SPP yang sudah tervalidasi?
4. Bagaimana menyampaikan report SPP dari Kepala Tata Usaha kepada Staff Keuangan Yayasan agar dapat ditinjau secara terstruktur?

## 1.3 Ruang Lingkup

Berdasarkan rumusan masalah di atas, dapat dijabarkan ruang lingkup pengembangan sebagai berikut:

1. Aplikasi pembayaran SPP MI Al Huda Kota Malang berbasis web ini menggunakan bahasa pemrograman PHP dan manajemen basis data MySQL.
2. Aplikasi ini memiliki 5 stakeholder (pengguna) yang masing-masing login dengan username dan password:
   a. Wali Murid.
   b. Petugas Administrasi.
   c. Petugas Tata Usaha (TU).
   d. Kepala Tata Usaha (Kepala TU).
   e. Staff Keuangan Yayasan.
3. Setelah login, sistem mengarahkan pengguna ke dashboard dan menu sesuai perannya.4. Wali Murid dapat melihat data diri dan data siswa (anaknya) pada dashboard.
5. Wali Murid dapat melakukan pembayaran SPP dengan langkah login pada sistem, memilih menu Pembayaran SPP, mengisi tanggal bayar, kelas, semester (Ganjil/Genap), jumlah nominal, dan catatan (opsional), mengunggah bukti pembayaran (kwitansi), lalu menyimpan. Pembayaran yang baru dikirim berstatus *Pending*.
6. Wali Murid dapat melihat riwayat pembayaran beserta status validasinya, serta membuka detail setiap pembayaran.
7. Petugas Administrasi dapat mengelola data siswa, yaitu menambah, mengubah, dan menghapus data siswa (NIS, nama, jenis kelamin, tempat dan tanggal lahir, alamat, kelas, nama dan pekerjaan wali, serta asal sekolah).
8. Petugas TU dapat mengelola akun Wali Murid, yaitu menambah, mengubah, dan menghapus akun wali (username, password, data pribadi, kontak). Setiap akun wali ditautkan ke satu siswa, dan siswa yang sudah memiliki akun wali tidak muncul lagi pada pilihan siswa saat menambah akun wali baru.
9. Kepala TU dapat memantau seluruh data pembayaran SPP pada dashboard dengan filter kelas dan semester.
10. Kepala TU dapat memvalidasi pembayaran dengan langkah login pada sistem, memilih menu ACC Pembayaran, memilih pembayaran yang berstatus *Pending*, memeriksa detail dan bukti pembayaran, lalu memilih ACC atau Tolak. Jika di-ACC, status pembayaran berubah menjadi *Valid*; jika ditolak, status menjadi *Rejected*. Sistem mencatat tanggal validasi, dan Wali Murid dapat melihat hasilnya pada riwayat pembayaran.
11. Kepala TU dapat mencetak laporan pembayaran SPP yang berstatus *Valid*, dengan pilihan filter kelas.
12. Kepala TU dapat mengunggah report SPP dalam format PDF per kelas dan semester, serta melihat daftar report yang telah diunggah.
13. Staff Keuangan Yayasan dapat melihat daftar report SPP yang diunggah Kepala TU, meninjau isi report melalui tampilan PDF, dan mengunduhnya.
14. Data yang dikelola tersimpan pada basis data `db_spp_rpa` yang terdiri atas tabel akun pengguna (wali, petugas TU, staff keuangan yayasan), tabel siswa, tabel pembayaran SPP, dan tabel report SPP.

## 1.4 Tujuan Pengembangan

Adapun tujuan pengembangan ini adalah:

1. Memanfaatkan sistem informasi untuk diimplementasikan pada pengelolaan pembayaran sumbangan pembinaan pendidikan (SPP) di sekolah MI Al Huda Kota Malang dengan berbasis web.
2. Menyediakan sarana bagi wali murid untuk membayar dan mengunggah bukti pembayaran SPP serta memantau statusnya, sehingga pembayaran melalui transfer bank tercatat dan tidak ada yang terlewat.
3. Menyediakan proses validasi pembayaran dan pembuatan laporan SPP yang terdokumentasi, dari petugas hingga Staff Keuangan Yayasan.

## 1.5 Manfaat Pengembangan

Manfaat dari pengembangan ini adalah sebagai berikut:

1. Bagi Wali Murid: dapat membayar SPP dan mengunggah bukti pembayaran tanpa harus datang ke sekolah, serta dapat memantau riwayat dan status validasi pembayaran.
2. Bagi Petugas Administrasi dan Petugas TU: data siswa dan akun wali murid terkelola secara terstruktur dalam satu basis data, sehingga tidak lagi bergantung pada pencatatan manual di buku kas.
3. Bagi Kepala TU: proses validasi pembayaran lebih cepat dan terdokumentasi, dan laporan pembayaran dapat dicetak sesuai kelas.
4. Bagi Staff Keuangan Yayasan: dapat menerima dan meninjau report SPP secara terstruktur dan terperinci tanpa menunggu berkas fisik.

## 1.6 Batasan Masalah

Sistem informasi ini dibatasi pada pengembangan dan implementasi sistem pembayaran Sumbangan Pembinaan Pendidikan (SPP) di MI Al Huda Kota Malang. Adapun batasan-batasan masalah yang diterapkan adalah sebagai berikut:

1. **Platform Sistem**: Sistem informasi pembayaran SPP ini berbasis web yang dirancang menggunakan PHP dan MySQL, dengan XAMPP sebagai web server pada tahap pengembangan, dan diakses melalui browser.

2. **Stakeholder yang Terlibat**: Sistem ini dirancang untuk digunakan oleh lima kategori pengguna, yaitu Wali Murid, Petugas Administrasi, Petugas Tata Usaha, Kepala Tata Usaha, dan Staff Keuangan Yayasan.

3. **Fungsi Utama Sistem**:
   - Wali Murid: mengisi dan mengirim pembayaran SPP beserta unggah bukti pembayaran, serta melihat riwayat dan detail pembayaran.
   - Petugas Administrasi: mengelola data siswa (tambah, ubah, hapus).
   - Petugas Tata Usaha: mengelola akun Wali Murid (tambah, ubah, hapus) dan menautkannya dengan siswa.
   - Kepala Tata Usaha: memvalidasi pembayaran (ACC atau Tolak), mencetak laporan pembayaran yang valid, serta mengunggah dan melihat report SPP.
   - Staff Keuangan Yayasan: melihat, meninjau, dan mengunduh report SPP yang diunggah Kepala TU.

4. **Cakupan Data Keuangan**: Sistem hanya mencakup pemasukan dari pembayaran SPP per siswa, per kelas (1 sampai 6), dan per semester (Ganjil/Genap). Sistem tidak mencakup pencatatan uang keluar atau pengeluaran operasional.

5. **Pembayaran dan Validasi**: Pembayaran dilakukan di luar sistem (misalnya transfer bank), dan sistem hanya mencatat data serta bukti pembayarannya. Sistem tidak terintegrasi dengan payment gateway. Validasi dilakukan secara manual oleh Kepala TU dengan memeriksa bukti pembayaran, dengan tiga status: *Pending* (menunggu), *Valid* (di-ACC), dan *Rejected* (ditolak). Sistem belum menyimpan alasan penolakan.

6. **Berkas Unggahan**: Bukti pembayaran berformat JPG, JPEG, PNG, atau PDF dan report SPP berformat PDF, masing-masing dengan ukuran maksimal 2 MB.

7. **Relasi Wali dan Siswa**: Satu akun Wali Murid ditautkan ke satu siswa.

8. **Laporan Keuangan**: Sistem menyediakan laporan pembayaran SPP dalam format cetak (halaman cetak browser) dan report berformat PDF yang diunggah oleh Kepala TU, berdasarkan data yang telah diinput. Sistem tidak menyediakan laporan harian atau bulanan otomatis, dan tidak mencakup fitur pengajuan keringanan SPP.

Dengan batasan ini, sistem informasi yang dirancang difokuskan untuk meningkatkan efisiensi dan transparansi dalam pengelolaan pembayaran SPP, tanpa mencakup fitur lain di luar kebutuhan utama MI Al Huda Kota Malang.

## 1.7 Organisasi Laporan

Laporan tugas akhir ini disusun dalam beberapa bab yang terstruktur untuk menjelaskan seluruh proses pengembangan sistem informasi pembayaran SPP di MI Al Huda Kota Malang. Adapun sistematika penulisannya adalah sebagai berikut:

**BAB I PENDAHULUAN**
Bab ini berisi latar belakang masalah, rumusan masalah, ruang lingkup, tujuan pengembangan, manfaat pengembangan, dan batasan masalah. Bab ini memberikan gambaran umum mengenai pentingnya sistem yang dikembangkan dan fokus dari pengembangan.

**BAB II DESKRIPSI ORGANISASI**
Bab ini menjelaskan identitas dan profil organisasi MI Al Huda Kota Malang, struktur organisasi, aktivitas yang dijalankan, serta lingkungan internal dan eksternal yang mendukung operasional organisasi, khususnya terkait pengelolaan pembayaran SPP.

**BAB III METODE PENGEMBANGAN**
Bab ini membahas metode penelitian yang digunakan, termasuk teknik pengumpulan data, analisis kebutuhan, dan tahapan pengembangan sistem. Diagram seperti use case diagram (lima aktor: Wali Murid, Petugas Administrasi, Petugas TU, Kepala TU, dan Staff Keuangan Yayasan), activity diagram, dan entity relationship diagram juga disajikan untuk menjelaskan desain sistem.

**BAB IV ANALISIS SISTEM INFORMASI**
Bab ini menguraikan analisis sistem yang ada di MI Al Huda Kota Malang, mencakup proses manual yang digunakan, permasalahan yang dihadapi, serta analisis kebutuhan sistem baru. Bab ini juga mencakup deskripsi sistem yang diusulkan.

**BAB V PERANCANGAN, IMPLEMENTASI, DAN PENGUJIAN SISTEM**
Bab ini berisi perancangan sistem informasi berbasis web, termasuk arsitektur sistem, desain antarmuka pengguna untuk setiap peran, dan implementasi basis data (`db_spp_rpa`). Selain itu, hasil pengujian sistem dengan metode black box testing disajikan untuk menunjukkan validasi fungsi sistem.

**BAB VI PENUTUP**
Bab ini berisi kesimpulan dari pengembangan sistem yang telah dilakukan, serta saran untuk pengembangan sistem ke depan agar lebih baik dan bermanfaat.

Organisasi laporan ini diharapkan dapat memandu pembaca dalam memahami seluruh proses pengembangan, dari identifikasi masalah hingga pengembangan solusi yang diimplementasikan.
