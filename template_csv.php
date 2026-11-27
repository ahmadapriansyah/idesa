<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
require_login();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="template_penduduk_idesa.csv"');
echo "\xEF\xBB\xBF";
echo "nik,no_kk,nama_lengkap,jenis_kelamin,tgl_lahir,pendidikan,alamat\r\n";
echo "3403121508980003,3403121508980000,Contoh Nama,L,1998-08-15,SMA,\"RT 01 RW 02 Desa Contoh\"\r\n";
