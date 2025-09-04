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
          <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-lg">
            Tambah Data
          </button>
          <br>
          <br>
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
                    <a onclick="hapus_data(<?php echo $mhs['id']; ?>)" class="btn btn-sm btn-danger">Hapus</a>

                    <a href="index.php?page=edit-data&id=<?php echo $mhs['id']; ?>"
                      class="btn btn-sm btn-success">Edit</a>

                    <a class="view-data btn btn-sm btn-primary" data-toggle="modal" data-target="#modal-view"
                      data-nama="<?php echo htmlspecialchars($mhs['nama']); ?>"
                      data-nim="<?php echo htmlspecialchars($mhs['nim']); ?>"
                      data-semester="<?php echo htmlspecialchars($mhs['semester']); ?>">
                      View data
                    </a>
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
      <!-- /.card -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>


<div class="modal fade" id="modal-lg">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah data</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="get" action="add/tambah_data.php">
        <div class="modal-body">
          <div class="form-row">
            <div class="col">
              <input type="text" class="form-control" placeholder="Name" name="nama" required>
            </div>
            <div class="col">
              <input type="text" class="form-control" placeholder="NIM" name="nim" required>
            </div>
            <div class="col">
              <select class="custom-select" id="inputGroupSelect01" name="semester" required>
                <option selected>Pilih</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
              </select>
            </div>
          </div>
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
        <div class="modal-footer end-start">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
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