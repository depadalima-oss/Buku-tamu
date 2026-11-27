<?php
require_once 'function.php';
wajib('operator');
include_once('templates/header.php');
$id = $_GET['id'] ?? '';
$hasil = isset($_POST['simpan']) ? ubah_tamu($_POST) : null;
$data = query("SELECT * FROM buku_tamu WHERE id_tamu=?", 's', [$id])[0] ?? null;
if (!$data) {
  echo "<script>location.href='buku-tamu.php'</script>";
  exit;
}
?>
<h1 class="h3 mb-4 text-gray-800">Ubah Data Tamu</h1>
<?php if ($hasil !== null) alert($hasil > 0, 'Data berhasil diubah!', 'Data gagal diubah!'); ?>
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6>Data Tamu</h6>
  </div>
  <div class="card-body">
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="id_tamu" value="<?= e($id) ?>">
      <input type="hidden" name="gambarLama" value="<?= e($data['gambar']) ?>">
      <div class="form-group row"><label class="col-sm-3 col-form-label">Nama Tamu</label>
        <div class="col-sm-8"><input type="text" class="form-control" name="nama_tamu" value="<?= e($data['nama_tamu']) ?>"></div>
      </div>
      <div class="form-group row"><label class="col-sm-3 col-form-label">Alamat</label>
        <div class="col-sm-8"><textarea class="form-control" name="alamat"><?= e($data['alamat']) ?></textarea></div>
      </div>
      <div class="form-group row"><label class="col-sm-3 col-form-label">No. Telepon</label>
        <div class="col-sm-8"><input type="text" class="form-control" name="no_hp" value="<?= e($data['no_hp']) ?>"></div>
      </div>
      <div class="form-group row"><label class="col-sm-3 col-form-label">Bertemu dg.</label>
        <div class="col-sm-8"><input type="text" class="form-control" name="bertemu" value="<?= e($data['bertemu']) ?>"></div>
      </div>
      <div class="form-group row"><label class="col-sm-3 col-form-label">Kepentingan</label>
        <div class="col-sm-8"><input type="text" class="form-control" name="kepentingan" value="<?= e($data['kepentingan']) ?>"></div>
      </div>
      <div class="form-group row"><label class="col-sm-3 col-form-label">Gambar Foto</label>
        <div class="col-sm-8">
          <img src="assets/upload_gambar/<?= e($data['gambar']) ?>" alt="" width="30%"><input type="file" class="form-control-file" name="gambar">
        </div>
      </div>
      <div class="form-group row">
        <div class="col-sm-11 d-flex justify-content-end">
          <a class="btn btn-danger mr-2" href="buku-tamu.php"><i class="fas fa-chevron-left"></i> Kembali</a>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php include_once('templates/footer.php'); ?>