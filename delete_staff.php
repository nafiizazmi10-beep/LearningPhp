<?php

    include 'koneksi.php';

   $id = $_GET['id'];

   $query = "DELETE FROM `staff` WHERE id = $id";

   mysqli_query($koneksi,$query);
   echo "berhasil menhapus data dengan id = $id";
   header("Location: staff.php");

?>

