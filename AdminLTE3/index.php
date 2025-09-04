<!DOCTYPE html>
<html>
<?php
session_start();
if (!$_SESSION['name']) {
  header("Location: ../index.php?session=expired");
}
include('template/header.php'); ?>
<?php include('../conf/config.php'); ?>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Navbar -->
    <?php include('template/navbar.php'); ?>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

      <!-- Logo -->
      <?php include('template/logo.php'); ?>

      <!-- Sidebar -->
      <?php include('template/sidebar.php'); ?>

    </aside>
    <!-- /.main-sidebar -->

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">

      <!-- Content Header (Page header) -->
      <?php include('template/page-header.php') ?>
      <!-- /.content-header -->

      <!-- Main content -->

      <?php
      if (isset($_GET['page'])) {
        if ($_GET['page'] == 'dashboard') {
          include('template/dashboard.php');
        } elseif ($_GET['page'] == 'data-mahasiswa') {
          include('data_mahasiswa.php');
        } elseif ($_GET['page'] == 'edit-data') {
          include('edit/edit_data.php');
        } elseif ($_GET['page'] == 'data-pembayaran') {
          include('data_pembayaran.php');
        } else {
          include('not_found.php');
        }
      } else {
        // kalau page tidak ada, default juga ke dashboard
        include(__DIR__ . '/template/dashboard.php');
      }
      ?>

      <!-- /.content -->

    </div>
    <!-- /.content-wrapper -->
    <!-- Footer -->
    <?php include('template/footer.php'); ?>
    <!-- /.footer -->

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->

  </div>
  <!-- ./wrapper -->
</body>

</html>