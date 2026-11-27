<?php
require_once 'function.php';
wajib('admin');
if (isset($_GET['id'])) {
    echo hapus_user($_GET['id']) > 0 ? "<script>alert('Data Berhasil di hapus!')</script>" : "<script>alert('Data Gagal di hapus!')</script>";
}
echo "<script>window.location.href='users.php'</script>";
