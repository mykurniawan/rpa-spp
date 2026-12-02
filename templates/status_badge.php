<?php
// Badge berwarna untuk status_validasi pembayaran SPP (Pending / Valid / Rejected)
if (!function_exists('badge_status')) {
    function badge_status($status)
    {
        $warna = [
            'Valid'    => 'bg-success',
            'Rejected' => 'bg-danger',
            'Pending'  => 'bg-warning',
        ];
        $kelas = $warna[$status] ?? 'bg-secondary';
        return '<span class="badge ' . $kelas . '">' . htmlspecialchars($status) . '</span>';
    }
}
