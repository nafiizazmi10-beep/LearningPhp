<?php



include 'koneksi.php';


$nama = 'belum diisi';
$kelas = 'belum ada';
$nilai = 'gaada nilai';
if( isset($_POST['a'], $_POST['b'], $_POST['nilai'])){
    $nama = $_POST['a'];
    $kelas = $_POST['b'];
    $nilai = $_POST['nilai'];
    if($nilai > 50){
        echo "lulus";
    }else{
        echo "ngga lulus";
    }

    $tambahData = "INSERT INTO `siswa`( `nama`, `kelas`, `nilai`) VALUES ('$nama','$kelas','$nilai')";

    mysqli_query($koneksi, $tambahData);
    echo "Berhasil menambah data";
    
}

?>
