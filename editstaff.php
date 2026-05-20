<?php

include 'koneksi.php';

$nomor_unik = $_GET['id'];

$query = "SELECT * FROM staff WHERE id = $nomor_unik";

$data = mysqli_query($koneksi, $query);

$take = mysqli_fetch_assoc($data);

// echo $take['nama'];
// echo $take['jabatan'];
// echo $take['alamat'];
?>

<form action="" method="POST">
    <input type="text" name="nama" id="" value="<?php echo $take['nama']; ?>">
    <input type="text" name="jabatan" id="" value="<?php echo $take['jabatan']; ?>">
    <input type="text" name="alamat" id="" value="<?php echo $take['alamat']; ?>">
    <button type="submit" name="Tombol">Update</button>
</form>

<?php

if (isset($_POST['Tombol'])) {
    echo "tombol sudah di klik";

    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];

    $query = "UPDATE staff SET nama='$nama', jabatan='$jabatan', alamat='$alamat' WHERE id=$nomor_unik";

    mysqli_query($koneksi, $query);
    header("Location: index.php");
}

?>