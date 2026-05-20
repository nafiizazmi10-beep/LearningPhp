<?php

include 'koneksi.php';

?>

<h1>Data Staff</h1>

<a href="index.php">Kembali</a>
<form method="post" action="logicstaff.php">

    <label>Nama</label>
    <input type="text" name="nama" placeholder="Masukan nama...">

    <label>Jabatan</label>
    <input type="text" name="jabatan" placeholder="Masukan jabatan...">

    <label>Alamat</label>
    <input type="text" name="alamat" placeholder="Masukan alamat...">

    <button type="submit">Send</button>

</form>
<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Alamat</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php
        
        $tampil = "SELECT * FROM staff";
        $data = mysqli_query($koneksi, $tampil);

        $no = 1;

        while($row = mysqli_fetch_assoc($data)){
        
        ?>

        <tr>
            <td><?php echo $no++ ?></td>
            <td><?php echo $row['nama'] ?></td>
            <td><?php echo $row['jabatan'] ?></td>
            <td><?php echo $row['alamat'] ?></td>
            <td>
                <a href="delete_staff.php?id=<?php echo $row['id']; ?>">Delete</a>
                <a href="editstaff.php?id=<?php echo $row['id']; ?>">Edit</a>
            </td>
        </tr>

        <?php } ?>
    </tbody>
</table>