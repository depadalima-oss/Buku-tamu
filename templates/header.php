<?php require_once __DIR__ . '/../function.php';
wajib();
$role = $_SESSION['role']; ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zie BukuTamu</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
  <div id="wrapper">
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon"><i class="fas fa-school"></i></div>
        <div class="sidebar-brand-text mx-3">Zie BukuTamu</div>
      </a>
      <hr class="sidebar-divider my-0">
      <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a></li>
      <?php if ($role == 'operator'): ?>
        <li class="nav-item"><a class="nav-link" href="buku-tamu.php"><i class="fas fa-fw fa-book-open"></i><span>Buku Tamu</span></a></li>
      <?php endif; ?>
      <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-fw fa-file-alt"></i><span>Users</span></a></li>
      <?php if ($role == 'admin'): ?>
        <li class="nav-item"><a class="nav-link" href="laporan.php"><i class="fas fa-fw fa-users"></i><span>Laporan</span></a></li>
      <?php endif; ?>
      <hr class="sidebar-divider d-none d-md-block">
      <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-fw fa-power-off"></i><span>Logout</span></a></li>
      <div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
    </ul>
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
          <span class="ml-auto small text-gray-600"><?= e($_SESSION['username']) ?> (<?= e($role) ?>)</span>
        </nav>
        <div class="container-fluid">