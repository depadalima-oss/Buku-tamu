<?php
require_once 'function.php';
wajib('operator');
if (isset($_GET['id'])) {
    echo hapus_tamu($_GET['id']) > 0 ? "<script>alert('Data Berhasil di hapus!')</script>" : "<script>alert('Data Gagal di hapus!')</script>";
}
echo "<script>window.location.href='buku-tamu.php'</script>";
