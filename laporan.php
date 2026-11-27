<?php
require_once 'function.php';
wajib();
if (isset($_POST['tampilkan'])) {
  $a = $_POST['p_awal'];
  $b = $_POST['p_akhir'];
  $link = "export-laporan.php?cari=true&p_awal=$a&p_akhir=$b";
  $buku_tamu = query("SELECT * FROM buku_tamu WHERE tanggal BETWEEN ? AND ?", 'ss', [$a, $b]);
} else {
  $link = 'export-laporan.php';
  $buku_tamu = query("SELECT * FROM buku_tamu ORDER BY tanggal DESC");
}
include_once('templates/header.php');
?>
<h1 class="h3 mb-4 text-gray-800">Laporan Tamu</h1>
<div class="row mx-auto d-flex justify-content-center">
  <div class="col-xl-7 col-md-6 mb-4">
    <div class="card border-left-primary shadow h-100 py-2">
      <div class="card-body">
        <form method="post">
          <div class="form-row align-items-center">
            <div class="col-auto font-weight-bold text-primary text-uppercase">Periode</div>
            <div class="col-auto"><input type="date" class="form-control mb-2" name="p_awal" required></div>
            <div class="col-auto font-weight-bold text-primary">s.d</div>
            <div class="col-auto"><input type="date" class="form-control mb-2" name="p_akhir" required></div>
            <div class="col-auto"><button type="submit" name="tampilkan" class="btn btn-primary mb-2">Tampilkan</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="card shadow mb-4">
  <div class="card-header py-3"><a href="<?= e($link) ?>" target="_blank" class="btn btn-success btn-icon-split">
      <span class="icon text-white-50"><i class="fas fa-file-excel"></i></span><span class="text">Export Laporan</span></a></div>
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
          </tr>
        </thead>
        <tbody><?php $no = 1;
                foreach ($buku_tamu as $t): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($t['tanggal']) ?></td>
              <td><?= e($t['nama_tamu']) ?></td>
              <td><?= e($t['alamat']) ?></td>
              <td><?= e($t['no_hp']) ?></td>
              <td><?= e($t['bertemu']) ?></td>
              <td><?= e($t['kepentingan']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include_once('templates/footer.php'); ?>