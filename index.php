

<?php

 include 'koneksi.php';
include 'logic.php';
?>
 
<h1>Selamat datang <?php echo $nama ?></h1>
<p>saya kelas <?php echo $kelas ?></p>
<a href="staff.php">Staff</a>

<form method="post">
    <label for="">Nama</label>
    <input type="text" name="a" placeholder="Masukan nama anda...">
    <input type="text" name="b" placeholder="Masukan kelas anda...">
    <input type="text" name="nilai" placeholder="Masukan Nilai anda...">
    <button type="submit">Send</button>
</form>
<?php
//  $i = 1;

//  while($i <= 5){
//     echo $i . '<br>';
//     $i++;
//  }
?>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Nilai</th>
            <th>Action</th>
        </tr>
    </thead>
   
    <tbody>
    <?php
       
    $tampil = 'SELECT * FROM siswa';

    $data =  mysqli_query($koneksi, $tampil);
    $no = 1;
    while($row = mysqli_fetch_assoc($data)){ 
    
    ?>
        <tr>
            <td><?php echo  $no++  ?></td> 
            <td><?php echo $row['nama'] ?></td> 
            <td><?php echo $row['kelas'] ?></td> 
            <td><?php echo $row['nilai'] ?></td>
            <td>
                 <a href="get.php?id=<?php echo $row['id']  ?>">Delete</a> 
                <a href="editsiswa.php?id=<?php echo $row['id']  ?>">Edit</a>
                </td> 
        </tr>
        <?php } ?>
    </tbody>
</table>

