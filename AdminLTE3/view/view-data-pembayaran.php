<?php
include('../../conf/config.php')
  ?>
<div class="modal fade" id="modal-lg">
  <div class="modal-dialog modal-lg">
    <div class="modal-content card card-info">
      <div class="card-header">
        <h3 class="card-title">Input Data Pembayaran</h3>
      </div>
      <div class="card-body">
        <div class="form-group row">
          <label class="col-sm-2 col-form-label">Nama</label>
          <div class="col-sm-10">
            <input type="text" class="form-control" value="<?php echo $_POST['nama']; ?>" readonly>
          </div>
        </div>
        <div class="form-group row">
          <label class="col-sm-2 col-form-label">NIM</label>
          <div class="col-sm-10">
            <input type="text" class="form-control" value="<?php echo $_POST['nim']; ?>" readonly>
          </div>
        </div>
        <div class="form-group row">
          <label class="col-sm-2 col-form-label">UAS</label>
          <div class="col-sm-10">
            <input type="number" class="form-control" id="uas" oninput="bayar()">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-sm-2 col-form-label">Semester</label>
          <div class="col-sm-10">
            <input type="number" class="form-control" id="smt" oninput="bayar()">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-sm-2 col-form-label">Jumlah</label>
          <div class="col-sm-10">
            <input type="text" class="form-control" id="hsl" readonly>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <button type="button" class="btn btn-info" onclick="bayar()">Bayar</button>
        <button type="button" class="btn btn-default float-right" data-dismiss="modal">Batal</button>
      </div>
    </div>
  </div>
</div>

<script>
  function bayar() {
    let uas = parseInt(document.getElementById('uas').value) || 0;
    let smt = parseInt(document.getElementById('smt').value) || 0;
    let jml = uas + smt;

    document.getElementById('hsl').value = jml;
  }
</script>


<div class="card">
  <div class="card-header">
    <h3 class="card-title">Data pembayaran : <?php
    echo $_POST['nim']
      ?></h3>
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
          <th>NIM</th>
          <th>Pembayaran</th>
          <th>Keterangan</th>
          <th>Tanggal Bayar</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 0;
        $total = 0;
        $nim = $_POST['nim'];
        $query = mysqli_query($koneksi, "SELECT * FROM tb_pembayaran WHERE nim = '$nim'");
        while ($mhs = mysqli_fetch_array($query)) {
          $no++;
          ?>
          <tr>
            <td width="5%"><?php echo $no; ?></td>
            <td><?php echo htmlspecialchars($mhs['nama']); ?></td>
            <td><?php echo htmlspecialchars($mhs['nim']); ?></td>
            <td class="text-right"><?php echo "Rp. " . number_format($mhs['pembayaran'], 0, ',', '.'); ?></td>
            <td><?php echo htmlspecialchars($mhs['keterangan']); ?></td>
            <td><?php echo htmlspecialchars($mhs['tgl_bayar']); ?></td>
          </tr>
          <?php $total += $mhs['pembayaran'];
        }
        ; ?>

      </tbody>
      <tfoot>
        <tr>
          <th colspan="3">Jumlah</th>
          <th class="text-right"><?php echo "Rp. " . number_format($total, 0, ',', '.'); ?></th>
          <th colspan="2"></th>
        </tr>
      </tfoot>
    </table>
  </div>
  <!-- /.card-body -->
</div>