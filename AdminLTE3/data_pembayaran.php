<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-12">
      <!-- /.card -->

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Data Mahasiswa</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM(s)</th>
                <th>Semester</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 0;
              $query = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa");
              while ($mhs = mysqli_fetch_array($query)) {
                $no++;
                ?>
                <tr>
                  <td width="5%"><?php echo $no; ?></td>
                  <td><?php echo htmlspecialchars($mhs['nama']); ?></td>
                  <td><?php echo htmlspecialchars($mhs['nim']); ?></td>
                  <td><?php echo htmlspecialchars($mhs['semester']); ?></td>
                  <td>
                    <a class="view-pembayaran btn btn-sm btn-warning" data-nama="<?php echo ($mhs['nama']); ?>" data-nim="<?php echo ($mhs['nim']); ?>">View
                      Pembayaran</a>
                  </td>

                </tr>
              <?php }
              ; ?>

            </tbody>
            <tfoot>
              <tr>
                <th>Rendering engine</th>
                <th>Browser</th>
                <th>Platform(s)</th>
                <th>Engine version</th>
                <th>CSS grade</th>
              </tr>
            </tfoot>
          </table>
        </div>
        <!-- /.card-body -->
      </div>
      <div id="hasil-view-pembayaran">

      </div>
      <!-- view data pembayaran  -->
      <?php //include('view/view-data-pembayaran.php') ?>
      <!-- end view  -->
      <!-- /.card -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>

<!-- modal input pembayaran  -->


<!-- end input pembayaran  -->

<!-- modal view data   -->

<div class="modal fade" id="modal-view">
  <div class="modal-dialog modal-view">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">View Data</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="get" action="add/tambah_data.php">
        <div class="modal-body" id="hasil-view-data">

        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success">Save changes</button>
        </div>
    </div>
    </form>

    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<script>
  function hapus_data(data_id) {
    Swal.fire({
      title: "Yakin hapus data ini?",
      text: "Data yang dihapus tidak bisa dikembalikan.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Ya, hapus!",
      cancelButtonText: "Batal"
    }).then((result) => {
      if (result.isConfirmed) {
        console.log("ID yang mau dihapus:", data_id);
        window.location.href = "delete/hapus_data.php?id=" + data_id;
      }
    });
  }
</script>