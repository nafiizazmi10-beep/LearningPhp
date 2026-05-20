<?php

include 'koneksi.php';

$nama = 'belum diisi';
$jabatan = 'belum ada';
$alamat = 'belum ada';

if(isset($_POST['nama'], $_POST['jabatan'], $_POST['alamat'])){

    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];

    $tambahData = "INSERT INTO staff (nama, jabatan, alamat)
                   VALUES ('$nama','$jabatan','$alamat')";

    mysqli_query($koneksi, $tambahData);

    echo "Berhasil menambah data staff";
    header("Location: staff.php");
}

?>