<?php

    include 'koneksi.php';

   $id = $_GET['id'];

   $query = "DELETE FROM `siswa` WHERE id = $id";

   mysqli_query($koneksi,$query);
   echo "berhasil menhapus data dengan id = $id";
   header("Location: index.php");

?>

