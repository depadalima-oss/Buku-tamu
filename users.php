<?php
require_once 'function.php';
wajib('admin');
include_once('templates/header.php');
$kodeuser = kode('users', 'id_user', 'usr', 2);
?>
<h1 class="h3 mb-4 text-gray-800">Data User</h1>
<?php
if (isset($_POST['simpan'])) alert(tambah_user($_POST) > 0, 'Data berhasil disimpan!', 'Data gagal disimpan!');
elseif (isset($_POST['ganti_password'])) alert(ganti_password($_POST) > 0, 'Password berhasil diubah!', 'Password gagal diubah!');
?>
<div class="card shadow mb-4">
  <div class="card-header py-3"><button type="button" class="btn btn-primary btn-icon-split" data-toggle="modal" data-target="#tambahModal">
      <span class="icon text-white-50"><i class="fas fa-plus"></i></span><span class="text">Data User</span></button></div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%">
        <thead>
          <tr>
            <th>No</th>
            <th>Username</th>
            <th>User Role</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1;
          foreach (query("SELECT * FROM users") as $u): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($u['username']) ?></td>
              <td><?= e($u['user_role']) ?></td>
              <td><button type="button" class="btn btn-info" data-toggle="modal" data-target="#gantiPassword" data-id="<?= e($u['id_user']) ?>">Ganti Password</button>
                <a class="btn btn-success" href="edit-user.php?id=<?= e($u['id_user']) ?>">Ubah</a>
                <a onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="btn btn-danger" href="hapus-user.php?id=<?= e($u['id_user']) ?>">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Data User</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form method="post">
        <div class="modal-body">
          <input type="hidden" name="id_user" value="<?= $kodeuser ?>">
          <div class="form-group row"><label class="col-sm-3 col-form-label">Username</label>
            <div class="col-sm-8"><input type="text" class="form-control" name="username" required></div>
          </div>
          <div class="form-group row"><label class="col-sm-3 col-form-label">Password</label>
            <div class="col-sm-8"><input type="password" class="form-control" name="password" required></div>
          </div>
          <div class="form-group row"><label class="col-sm-3 col-form-label">User Role</label>
            <div class="col-sm-8">
              <select class="form-control" name="user_role">
                <option value="admin">Administrator</option>
                <option value="operator">Operator</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="gantiPassword" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ganti Password</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form method="post">
        <div class="modal-body">
          <input type="hidden" name="id_user" id="id_user">
          <div class="form-group row"><label class="col-sm-4 col-form-label">Password Baru</label>
            <div class="col-sm-7"><input type="password" class="form-control" name="password" required></div>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
          <button type="submit" name="ganti_password" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include_once('templates/footer.php'); ?>