<?php
// proses_acc_spp.php
// Memvalidasi pembayaran SPP oleh Kepala TU: ACC (Valid) atau Tolak (Rejected)
session_start();

if (!isset($_SESSION['login_status']) || $_SESSION['role'] !== "Kepala TU") {
    header("Location: /rpa-spp/index.php?msg=not_allowed");
    exit();
}

include "../connect.php";

if (!isset($_POST['id_pembayaran'])) {
    header("Location: /rpa-spp/page/kepala_tu/acc_pembayaran_spp.php?msg=invalid_data");
    exit();
}

$id_pembayaran = intval($_POST['id_pembayaran']); // sanitize
$aksi          = $_POST['aksi'] ?? 'acc';

if ($aksi === 'tolak') {
    $status_baru = 'Rejected';
    $msg_ok      = 'tolak_success';
    $msg_gagal   = 'tolak_failed';
} else {
    $status_baru = 'Valid';
    $msg_ok      = 'acc_success';
    $msg_gagal   = 'acc_failed';
}

// Hanya pembayaran yang masih Pending yang boleh divalidasi
$sql = "UPDATE t_pembayaran_spp
        SET tgl_validasi = NOW(), status_validasi = '$status_baru'
        WHERE id_pembayaran = $id_pembayaran AND status_validasi = 'Pending'";
$result = mysqli_query($connect, $sql);

if ($result && mysqli_affected_rows($connect) > 0) {
    header("Location: /rpa-spp/page/kepala_tu/acc_pembayaran_spp.php?msg=$msg_ok");
    exit();
} else {
    header("Location: /rpa-spp/page/kepala_tu/acc_pembayaran_spp.php?msg=$msg_gagal");
    exit();
}
