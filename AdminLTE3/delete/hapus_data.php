<?php
include('../../conf/config.php');

$id = $_GET['id'];

// jangan sertakan kolom id
$query = mysqli_query($koneksi, "DELETE FROM tb_mahasiswa WHERE id=$id");


if ($query) {
  header('Location: ../index.php?page=data-mahasiswa');
} else {
  echo "Gagal simpan data: " . mysqli_error($koneksi);
}
?>