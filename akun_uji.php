<?php
http_response_code(403);
exit;
/*
AKUN UJI LOKAL (db_spp_rpa). Jangan di-commit, hapus sebelum sistem dipakai sungguhan.

  username   password   peran
  uji_adm    Uji652f9   Petugas Administrasi
  uji_tu     Uji8a214   Petugas TU
  uji_katu   Uji98ba4   Kepala TU
  uji_staf   Ujid0939   Staff Keuangan Yayasan

Akun wali uji (uji_wali), siswa uji, dan pembayaran ujinya sudah dihapus.
Untuk menguji sebagai wali murid, buat lagi lewat menu Petugas TU.

Menghapus akun uji (jalankan di phpMyAdmin):
  DELETE FROM t_petugas_tu WHERE username IN ('uji_adm','uji_tu','uji_katu');
  DELETE FROM t_staff_keu_yys WHERE username = 'uji_staf';
*/
