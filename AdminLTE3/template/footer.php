<footer class="main-footer">
  <strong>Copyright &copy; 2014-2019
    <a href="http://adminlte.io">AdminLTE.io</a>.
  </strong>
  All rights reserved.
  <div class="float-right d-none d-sm-inline-block">
    <b>Version</b> 3.0.1-pre
  </div>
</footer>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<script src="dist/js/adminlte.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true,
      "lengthChange": true,
      "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });

  $('.view-data').click(function () {
    var nama = $(this).attr('data-nama');
    var nim = $(this).attr('data-nim');
    var semester = $(this).attr('data-semester');

    $.ajax({
      url: "view/view-data-mahasiswa.php",
      type: "POST", // lebih umum dipakai "type" dibanding "method"
      data: {
        nama: nama,
        nim: nim,
        semester: semester
      },
      dataType: "html",
      success: function (data) {
        $('#hasil-view-data').html(data);
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error: " + status + " - " + error);
      }
    });

    console.log(nim);
  });

  $('.view-pembayaran').click(function () {
    var nama = $(this).attr('data-nama');
    var nim = $(this).attr('data-nim');
    // var semester = $(this).attr('data-semester');

    $.ajax({
      url: "view/view-data-pembayaran.php",
      method: "POST", // lebih umum dipakai "type" dibanding "method"
      data: {
        nim: nim,
        nama: nama,
      },
      dataType: "html",
      success: function (data) {
        $('#hasil-view-pembayaran').html(data);
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error: " + status + " - " + error);
      }
    });

    console.log(nim);
  });
</script>