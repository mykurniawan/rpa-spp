[PROJECT-SPP-RPA] [40%] ==> [5x] [75%payed]
(Status diperbarui 24-11-2026 setelah dicek ke kode)

1. halaman wali [-detail]
    11. detail dashboard [done: dashboard menampilkan profil siswa (NIS, nama, kelas); ringkasan pembayaran belum ada]

2. halaman tu [-detail]
 21. jika mahasiswa sudah terdaftar dengan wali maka pilihan mahasiswa tidak muncul di input tambah wali [done]
 
3. halaman administrasi [-detail] [done: dashboard + input/edit/hapus siswa]

4. halaman wali
    41. t_pembayaran_spp fix this tabel:
        semester[done]
        status_validasi ENUM('Pending','Valid','Rejected') DEFAULT 'Pending'[done; default kolom di DB = NULL, 'Pending' diisi lewat proses_pembayaran_spp.php]
        tgl_validasi timestamp[partial: terisi saat ACC/Tolak, tapi kolom NOT NULL default current_timestamp sehingga data Pending sudah punya tanggal; sebaiknya dibuat NULL]
        lihat detile pembayaran[done: modal Detail di riwayat_pembayaran.php; detail_pembayaran_spp.php hanya stub]

5. kepala tata usaha
    51. halaman dashboard dll [done: dashboard + filter kelas/semester + cetak laporan]
    52. validasi pembayaran [done: ACC -> Valid, Tolak -> Rejected (ditambah 24-11-2026)]
        report ke keuangan [done: upload_report_spp.php + data_report.php]

6. staff keuangan yayasan 
    61. halaman dashboard dll [done: daftar report SPP]
    62. review report & laporan keuangan spp [done: review_report_spp.php (lihat PDF + unduh); belum ada aksi validasi/komentar dari staff keuangan]

login-logout-session [proses100%]
pengecekan salah login alert [OK]
pengecekan login alert [ok]

[BELUM / CATATAN]
- Bug login staff keuangan: proses_login.php membaca $data['id_tu'], padahal kolom tabelnya id_staff_keu.
- Password petugas TU/Kepala TU/staff keuangan masih plain text (kolom varchar(8)).
- Skrip lain di proses/ belum memeriksa session/peran (proses_acc_spp.php sudah).
- Alasan penolakan (Rejected) belum disimpan; perlu kolom baru jika dibutuhkan.


Tambah Filter Lain (Contoh: status)
$filter = [];

if ($kelas !== '') {
    $filter[] = "p.kelas = '$kelas'";
}

$filter[] = "p.status_validasi = 'Pending'";

$where = '';
if (!empty($filter)) {
    $where = 'WHERE ' . implode(' AND ', $filter);
}

Tambah Filter Lain (Contoh: status)

[filterkelasfix]
$kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';

$where = [];
// if ($kelas !== '') {
//     $kelas = mysqli_real_escape_string($connect, $kelas);
//     $where = "WHERE p.kelas = '$kelas'";
// }

if ($kelas !== '') {
    $kelas = mysqli_real_escape_string($connect, $kelas);
    $where[] = "p.kelas = '$kelas'";
}

if ($semester !== '') {
    $semester = mysqli_real_escape_string($connect, $semester);
    $where[] = "p.semester = '$semester'";
}

$where_sql = '';
if (!empty($where)) {
    $where_sql = 'WHERE ' . implode(' AND ', $where);
}

$sql = "SELECT 
        p.id_pembayaran,
        p.tgl_bayar,
        p.semester,
        p.kelas,
        p.status_validasi,
        p.jumlah_bayar,
        p.tgl_validasi,
        w.nama AS nama_wali,
        s.nama AS nama_siswa
    FROM t_pembayaran_spp p
    LEFT JOIN t_wali w ON p.id_wali = w.id_wali
    LEFT JOIN t_siswa s ON p.id_siswa = s.id_siswa
    $where_sql
    ORDER BY p.id_pembayaran DESC
";

$query = mysqli_query($connect, $sql);

if (!$query) {
    die("Query gagal dijalankan: " . mysqli_error($connect));
}
[filterkelasfix]


