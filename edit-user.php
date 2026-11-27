<?php
require_once 'function.php';
wajib('admin');
include_once('templates/header.php');
$id = $_GET['id'] ?? '';
$hasil = isset($_POST['simpan']) ? ubah_user($_POST) : null;
$data = query("SELECT * FROM users WHERE id_user=?", 's', [$id])[0] ?? null;
if (!$data) {
  echo "<script>location.href='users.php'</script>";
  exit;
}
?>
<h1 class="h3 mb-4 text-gray-800">Ubah Data User</h1>
<?php if ($hasil !== null) alert($hasil > 0, 'Data berhasil diubah!', 'Data gagal diubah!'); ?>
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6>Data User</h6>
  </div>
  <div class="card-body">
    <form method="post">
      <input type="hidden" name="id_user" value="<?= e($id) ?>">
      <div class="form-group row"><label class="col-sm-3 col-form-label">Username</label>
        <div class="col-sm-8"><input required type="text" class="form-control" name="username" value="<?= e($data['username']) ?>"></div>
      </div>
      <div class="form-group row"><label class="col-sm-3 col-form-label">User Role</label>
        <div class="col-sm-8">
          <select class="form-control" name="user_role">
            <option value="admin" <?= $data['user_role'] == 'admin' ? 'selected' : '' ?>>Administrator</option>
            <option value="operator" <?= $data['user_role'] == 'operator' ? 'selected' : '' ?>>Operator</option>
          </select>
        </div>
      </div>
      <div class="form-group row">
        <div class="col-sm-11 d-flex justify-content-end">
          <a class="btn btn-danger mr-2" href="users.php"><i class="fas fa-chevron-left"></i> Kembali</a>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php include_once('templates/footer.php'); ?>