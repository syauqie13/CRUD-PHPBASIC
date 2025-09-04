<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa WHERE id='$id'");
$view = mysqli_fetch_array($query);
?>
<section class="content">
  <div class="container-fluid">
    <div class="card card-warning">
      <div class="card-header">
        <h3 class="card-title">Edit data mahasiswa</h3>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <form role="form" method="post" action="update/update_data.php" enctype="multipart/form-data">
          <div class="row">
            <div class="col-sm-6">
              <!-- text input -->
              <div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" placeholder="Enter ..." name="nama"
                  value="<?php echo $view['nama'] ?>">
                <input type="text" class="form-control" placeholder="Enter ..." name="id"
                  value="<?php echo $view['id'] ?>" hidden>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control" placeholder="Enter ..."
                  value="<?php echo $view['nim'] ?>">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-6">
              <!-- select -->
              <div class="form-group">
                <label>Semester</label>
                <select class="custom-select" id="inputGroupSelect01" name="semester" required>
                  <option value="<?php echo $view['semester'] ?>" selected><?php echo $view['semester'] ?></option>
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                </select>
              </div>
            </div>
            <div class="col-sm-6">
              <label class="form-label" for="customFile">Upload foto</label>
              <input type="file" class="form-control" id="customFile" name="foto" />
            </div>
          </div>
          <div class="row">
            <div class="col-sm-12">
              <img src="foto/<?php echo $view['foto'] ?>" alt="" width="100px" class="rounded float-right">
            </div>
          </div>
          <div class="row">
            <div class="col-sm-12">
              <button type="submit" class="btn btn-sm btn-info">Simpan</button>
            </div>
          </div>
        </form>
      </div>
      <!-- /.card-body -->
    </div>
  </div>
</section>