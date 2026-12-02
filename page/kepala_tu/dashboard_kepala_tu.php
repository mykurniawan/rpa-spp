<?php
session_start();
if (!isset($_SESSION['login_status']) || $_SESSION['role'] !== "Kepala TU") {
    header("Location: ../../index.php?msg=not_allowed");
    exit();
}
?>
<?php include "../../connect.php";
include "../../templates/status_badge.php";
$kelas    = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';

$conditions = [];

if ($kelas !== '') {
    $kelas = mysqli_real_escape_string($connect, $kelas);
    $conditions[] = "p.kelas = '$kelas'";
}

if ($semester !== '') {
    $semester = mysqli_real_escape_string($connect, $semester);
    $conditions[] = "p.semester = '$semester'";
}

$where = '';
if (!empty($conditions)) {
    $where = 'WHERE ' . implode(' AND ', $conditions);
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
    $where
    ORDER BY p.id_pembayaran DESC
";

$query = mysqli_query($connect, $sql);

if (!$query) {
    die('Query gagal: ' . mysqli_error($connect));
}


?>


<?php include "../../templates/sidebar/sidebar_kepala_tu.php" ?>
<div class="page-heading">
    <?php
    if (isset($_GET['msg'])) {

        $msg = $_GET['msg'];
        if ($msg === 'login_success') {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">Login Berhasil (Selamat Datang).<button type="button" class="btn-close" aria-label="Close" onclick="this.parentElement.remove()"></button></div>';
        }
    }
    ?>

    <?php
    // Notifikasi pesan sukses / gagal input data
    if (isset($_GET['msg'])) {
        $msg = $_GET['msg'];
        if ($msg === 'input_sukses') {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">Data wali berhasil ditambahkan.<button type="button" class="btn-close" aria-label="Close" onclick="this.parentElement.remove()"></button></div>';
        } elseif ($msg === 'input_gagal') {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">Gagal menambahkan data wali.<button type="button" class="btn-close" aria-label="Close" onclick="this.parentElement.remove()"></button></div>';
        }
    }
    ?>
    <h3>Selamat datang di sistem pembayaran spp MI Al-Huda</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-12">
            <div class="row">
                <div class="row">
                    <!-- <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <div class="stats-icon purple mb-2">
                                            <i class="iconly-boldShow"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Biaya SPP</h6>
                                        <h6 class="font-extrabold mb-0">300.000 </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div class="col-6 col-lg-6 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <!-- <div class="col-md-6 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <h6>Pilih Kelas</h6>
                                    </div> -->
                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-7">
                                        <!-- <h6 class="text-muted font-semibold">haha</h6> -->
                                        <h6 class="font-extrabold mb-0">Pilih Kelas</h6> <br>
                                    </div>
                                    <form method="GET">
                                        <select name="kelas" class="form-select" onchange="this.form.submit()">
                                            <option value="">Pilih</option>
                                            <option value="1" <?= ($kelas == '1') ? 'selected' : '' ?>>Kelas 1</option>
                                            <option value="2" <?= ($kelas == '2') ? 'selected' : '' ?>>Kelas 2</option>
                                            <option value="3" <?= ($kelas == '3') ? 'selected' : '' ?>>Kelas 3</option>
                                            <option value="4" <?= ($kelas == '4') ? 'selected' : '' ?>>Kelas 4</option>
                                            <option value="5" <?= ($kelas == '5') ? 'selected' : '' ?>>Kelas 5</option>
                                            <option value="6" <?= ($kelas == '6') ? 'selected' : '' ?>>Kelas 6</option>
                                        </select>
                                    <!-- </form> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-6 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <!-- <div class="col-md-6 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <h6>Pilih Kelas</h6>
                                    </div> -->
                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-7">
                                        <!-- <h6 class="text-muted font-semibold">haha</h6> -->
                                        <h6 class="font-extrabold mb-0">Semester</h6> <br>
                                    </div>
                                    <!-- <form method="GET"> -->
                                        <select name="semester" class="form-select" onchange="this.form.submit()">
                                            <option value="">Pilih</option>
                                            <option value="Ganjil" <?= ($semester == 'Ganjil') ? 'selected' : '' ?>>Ganjil</option>
                                            <option value="Genap" <?= ($semester == 'Genap') ? 'selected' : '' ?>>Genap</option>
                                        </select>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <div class="stats-icon green mb-2">
                                            <i class="iconly-boldAdd-User"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Kelas</h6>
                                        <h6 class="font-extrabold mb-0">haha</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <!-- <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <div class="stats-icon red mb-2">
                                            <i class="iconly-boldBookmark"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Riwayat Pembayaran</h6>
                                        <h6 class="font-extrabold mb-0"></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Pembayaran SPP yang Masuk</h4>
                        </div>
                        <div class="card-body">


                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        Data pembayaran SPP
                                    </h5>

                                </div>
                                <div class="card-body">

                                    <table class="table table-striped" id="table1">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <!-- <th>ID Pembayaran</th> -->
                                                <th>Wali</th>
                                                <!-- <th>Password</th> -->
                                                <th>Siswa</th>
                                                <th>Tanggal Bayar</th>
                                                <th>Kelas</th>
                                                <th>Semester</th>
                                                <th>Status</th>
                                                <th>Nominal</th>
                                                <th>tgl verifikasi</th>
                                                <!-- <th>email</th>
                                                <th>Siswa</th>
                                            </tr> -->
                                        </thead>
                                        <tbody>
                                            <?php
                                            // inisialisasi nomor urut
                                            $no = 1;

                                            // cek apakah ada data
                                            if (mysqli_num_rows($query) > 0) {
                                                while ($data = mysqli_fetch_assoc($query)) {
                                                    echo "<tr>";
                                                    echo "<td>" . $no++ . "</td>"; // nomor urut
                                                    // echo "<td>" . htmlspecialchars($data['id_pembayaran']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($data['nama_wali']) . "</td>";
                                                    // echo "<td>" . htmlspecialchars($data['password']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($data['nama_siswa']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($data['tgl_bayar']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($data['kelas']) . "</td>";
                                                    // echo "<td>" . htmlspecialchars($data['tgl_lahir']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($data['semester']) . "</td>";
                                                    echo "<td>" . badge_status($data['status_validasi']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($data['jumlah_bayar']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($data['tgl_validasi']) . "</td>";
                                                    // echo "<td>" . htmlspecialchars($data['nama_siswa']) . "</td>";
                                                    echo "<td>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='6' class='text-center'>Belum ada data pembayaran valid.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                        <script>
                                            // Auto-fade and remove alerts after 4 seconds
                                            document.addEventListener('DOMContentLoaded', function() {
                                                var alerts = document.querySelectorAll('.alert');
                                                if (alerts.length) {
                                                    alerts.forEach(function(alert) {
                                                        setTimeout(function() {
                                                            alert.style.transition = 'opacity 0.5s ease';
                                                            alert.style.opacity = '0';
                                                            setTimeout(function() {
                                                                if (alert.parentNode) alert.parentNode.removeChild(alert);
                                                            }, 500);
                                                        }, 4000);
                                                    });
                                                    // Remove the `msg` query parameter from URL so refreshing won't re-show the alert
                                                    try {
                                                        var url = new URL(window.location.href);
                                                        if (url.searchParams.has('msg')) {
                                                            url.searchParams.delete('msg');
                                                            window.history.replaceState(null, document.title, url.pathname + url.search + url.hash);
                                                        }
                                                    } catch (e) {}
                                                }
                                            });
                                        </script>
                                    </table>
                                    <div class="mt-3 text-end">
                                        <a href="cetak_pembayaran_spp.php?kelas=<?= urldecode($kelas) ?>" target="_blank" class="btn btn-success">
                                            Cetak
                                        </a>
                                    </div>


                                </div>
                            </div>
                            <!-- <div id="chart-profile-visit"></div> -->
                        </div>
                    </div>
                </div>
            </div>


        </div>
        <!-- <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body py-4 px-4">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xl">
                            <img src="../../assets/compiled/jpg/1.jpg" alt="Face 1">
                        </div>
                        <div class="ms-3 name">
                            <h5 class="font-bold">John Duck</h5>
                            <h6 class="text-muted mb-0">@johnducky</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Recent Messages</h4>
                </div>
                <div class="card-content pb-4">
                    <div class="recent-message d-flex px-4 py-3">
                        <div class="avatar avatar-lg">
                            <img src="../assets/compiled/jpg/4.jpg">
                        </div>
                        <div class="name ms-4">
                            <h5 class="mb-1">Hank Schrader</h5>
                            <h6 class="text-muted mb-0">@johnducky</h6>
                        </div>
                    </div>
                    <div class="recent-message d-flex px-4 py-3">
                        <div class="avatar avatar-lg">
                            <img src="../assets/compiled/jpg/5.jpg">
                        </div>
                        <div class="name ms-4">
                            <h5 class="mb-1">Dean Winchester</h5>
                            <h6 class="text-muted mb-0">@imdean</h6>
                        </div>
                    </div>
                    <div class="recent-message d-flex px-4 py-3">
                        <div class="avatar avatar-lg">
                            <img src="../assets/compiled/jpg/1.jpg">
                        </div>
                        <div class="name ms-4">
                            <h5 class="mb-1">John Dodol</h5>
                            <h6 class="text-muted mb-0">@dodoljohn</h6>
                        </div>
                    </div>
                    <div class="px-4">
                        <button class='btn btn-block btn-xl btn-outline-primary font-bold mt-3'>Start Conversation</button>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Visitors Profile</h4>
                </div>
                <div class="card-body">
                    <div id="chart-visitors-profile"></div>
                </div>
            </div>
        </div> -->
    </section>
</div>

<script>
    // Auto-fade and remove alerts after 4 seconds
    document.addEventListener('DOMContentLoaded', function() {
        var alerts = document.querySelectorAll('.alert');
        if (alerts.length) {
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        if (alert.parentNode) alert.parentNode.removeChild(alert);
                    }, 500);
                }, 4000);
            });

            // Remove the `msg` query parameter from URL so refreshing won't re-show the alert
            try {
                var url = new URL(window.location.href);
                if (url.searchParams.has('msg')) {
                    url.searchParams.delete('msg');
                    // Replace current history entry without reloading
                    window.history.replaceState(null, document.title, url.pathname + url.search + url.hash);
                }
            } catch (e) {
                // ignore on older browsers
            }
        }
    });
</script>
<?php include "./../../templates/footer.php" ?>