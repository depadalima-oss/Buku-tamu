<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'koneksi.php';

function e($s)
{
    return htmlspecialchars($s ?? '');
}
function query($sql, $t = '', $p = [])
{
    global $koneksi;
    $s = mysqli_prepare($koneksi, $sql);
    if ($p) mysqli_stmt_bind_param($s, $t, ...$p);
    mysqli_stmt_execute($s);
    $r = mysqli_stmt_get_result($s);
    $rows = [];
    while ($r && $row = mysqli_fetch_assoc($r)) $rows[] = $row;
    return $rows;
}
function run($sql, $t, $p)
{
    global $koneksi;
    $s = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($s, $t, ...$p);
    mysqli_stmt_execute($s);
    return mysqli_stmt_affected_rows($s);
}
function kode($tabel, $kol, $huruf, $pad)
{
    $m = query("SELECT MAX($kol) m FROM $tabel")[0]['m'];
    return $huruf . sprintf("%0{$pad}d", (int)substr($m ?? '', strlen($huruf)) + 1);
}
function wajib($role = null)
{
    if (!isset($_SESSION['login'])) {
        header('Location: login.php');
        exit;
    }
    if ($role && $_SESSION['role'] !== $role) {
        echo "<script>alert('anda tidak memiliki akses');location.href='index.php'</script>";
        exit;
    }
}
function uploadGambar()
{
    $f = $_FILES['gambar'];
    $err = $f['error'];
    if ($err === 4) {
        echo "<script>alert('pilih gambar terlebih dahulu!')</script>";
        return false;
    }
    $eks = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($eks, ['jpg', 'jpeg', 'png'])) {
        echo "<script>alert('File yang diunggah harus gambar!')</script>";
        return false;
    }
    if ($f['size'] > 1000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!')</script>";
        return false;
    }
    $baru = uniqid() . '.' . $eks;
    move_uploaded_file($f['tmp_name'], 'assets/upload_gambar/' . $baru);
    return $baru;
}
function tambah_tamu($d)
{
    $g = uploadGambar();
    if (!$g) return false;
    return run(
        "INSERT INTO buku_tamu VALUES (?,?,?,?,?,?,?,?)",
        'ssssssss',
        [$d['id_tamu'], date('Y-m-d'), $d['nama_tamu'], $d['alamat'], $d['no_hp'], $d['bertemu'], $d['kepentingan'], $g]
    );
}
function ubah_tamu($d)
{
    $g = ($_FILES['gambar']['error'] === 4) ? $d['gambarLama'] : uploadGambar();
    if (!$g) return false;
    return run(
        "UPDATE buku_tamu SET nama_tamu=?,alamat=?,no_hp=?,bertemu=?,kepentingan=?,gambar=? WHERE id_tamu=?",
        'sssssss',
        [$d['nama_tamu'], $d['alamat'], $d['no_hp'], $d['bertemu'], $d['kepentingan'], $g, $d['id_tamu']]
    );
}
function hapus_tamu($id)
{
    return run("DELETE FROM buku_tamu WHERE id_tamu=?", 's', [$id]);
}
function tambah_user($d)
{
    return run(
        "INSERT INTO users VALUES (?,?,?,?)",
        'ssss',
        [$d['id_user'], $d['username'], password_hash($d['password'], PASSWORD_DEFAULT), $d['user_role']]
    );
}
function ubah_user($d)
{

return run("UPDATE users SET username=?,user_role=? WHERE id_user=?", 'sss', [$d['username'], $d['user_role'], $d['id_user']]);
}
function hapus_user($id)
{
    return run("DELETE FROM users WHERE id_user=?", 's', [$id]);
}
function ganti_password($d)
{
    if (strlen($d['password']) < 8) {
        echo "<div class='alert alert-danger'>Password harus minimal 8 karakter!</div>";
        return false;
    }
    return run("UPDATE users SET password=? WHERE id_user=?", 'ss' , [password_hash($d['password'], PASSWORD_DEFAULT), $d['id_user']]);
}
function alert($ok, $pesanOk, $pesanGagal)
{
    echo $ok ? "<div class='alert alert-success'>$pesanOk</div>" : "<div class='alert alert-danger'>$pesanGagal</div>";
}
