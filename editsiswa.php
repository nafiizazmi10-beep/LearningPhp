<?php

include 'koneksi.php';

$nomor_unik = $_GET['id'];

$query = "SELECT * FROM siswa WHERE id = $nomor_unik";

$data = mysqli_query($koneksi, $query);

$take = mysqli_fetch_assoc($data);

// echo $take['nama'];
// echo $take['kelas'];
?>

<form action="" method="POST">
    <input type="text" name="nama" id="" value="<?php echo $take['nama']; ?>">
    <input type="text" name="kelas" id="" value="<?php echo $take['kelas']; ?>">
    <input type="text" name="nilai" id="" value="<?php echo $take['nilai']; ?>">
    <button type="submit" name="Tombol">Update</button>
</form>

<?php

if (isset($_POST['Tombol'])) {
    echo "tombol sudah di klik";

    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $nilai = $_POST['nilai'];

    $query = "UPDATE siswa SET nama='$nama', kelas='$kelas', nilai='$nilai' WHERE id=$nomor_unik";

    mysqli_query($koneksi, $query);
    header("Location: index.php");
}

?>