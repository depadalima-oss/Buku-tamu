<?php
require_once 'function.php';
wajib('operator');
include_once('templates/header.php');
$kodeTamu = kode('buku_tamu', 'id_tamu', 'zt', 3);
?>
<h1 class="h3 mb-4 text-gray-800">Buku Tamu</h1>
<?php if (isset($_POST['simpan'])) alert(tambah_tamu($_POST) > 0, 'Data berhasil disimpan!', 'Data gagal disimpan!'); ?>
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <button type="button" class="btn btn-primary btn-icon-split" data-toggle="modal" data-target="#tambahModal">
      <span class="icon text-white-50"><i class="fas fa-plus"></i></span><span class="text">Data Tamu</span></button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Tamu</th>
            <th>Alamat</th>
            <th>No. Telp/HP</th>
            <th>Bertemu Dengan</th>
            <th>Kepentingan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1;
          foreach (query("SELECT * FROM buku_tamu") as $t): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($t['tanggal']) ?></td>
              <td><?= e($t['nama_tamu']) ?></td>
              <td><?= e($t['alamat']) ?></td>
              <td><?= e($t['no_hp']) ?></td>
              <td><?= e($t['bertemu']) ?></td>
              <td><?= e($t['kepentingan']) ?></td>
              <td><a class="btn btn-success" href="edit-tamu.php?id=<?= e($t['id_tamu']) ?>">Ubah</a>
                <a onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="btn btn-danger" href="hapus-tamu.php?id=<?= e($t['id_tamu']) ?>">Hapus</a>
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
        <h5 class="modal-title">Tambah Data Tamu</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="id_tamu" value="<?= $kodeTamu ?>">
          <div class="form-group row"><label class="col-sm-3 col-form-label">Nama Tamu</label>
            <div class="col-sm-8"><input type="text" class="form-control" name="nama_tamu" required></div>
          </div>
          <div class="form-group row"><label class="col-sm-3 col-form-label">Alamat</label>
            <div class="col-sm-8"><textarea class="form-control" name="alamat" required></textarea></div>
          </div>
          <div class="form-group row"><label class="col-sm-3 col-form-label">No. Telepon</label>
            <div class="col-sm-8"><input type="text" class="form-control" name="no_hp" maxlength="13"></div>
          </div>
          <div class="form-group row"><label class="col-sm-3 col-form-label">Bertemu dg.</label>
            <div class="col-sm-8"><input type="text" class="form-control" name="bertemu" required></div>
          </div>
          <div class="form-group row"><label class="col-sm-3 col-form-label">Kepentingan</label>
            <div class="col-sm-8"><input type="text" class="form-control" name="kepentingan" required></div>
          </div>
          <div class="form-group row"><label class="col-sm-3 col-form-label">Unggah Foto</label>
            <div class="col-sm-8"><input type="file" class="form-control-file" name="gambar"></div>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include_once('templates/footer.php'); ?>