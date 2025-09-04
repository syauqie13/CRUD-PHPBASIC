<?php
include('../../conf/config.php');

$nama = $_GET['nama'];
$nim = $_GET['nim'];
$semester = $_GET['semester'];

// jangan sertakan kolom id
$query = mysqli_query($koneksi, "INSERT INTO tb_mahasiswa (nama, nim, semester) VALUES ('$nama', '$nim', '$semester')");


if ($query) {
  header('Location: ../index.php?page=data-mahasiswa');
} else {
  echo "Gagal simpan data: " . mysqli_error($koneksi);
}
?>