<?php
$koneksi = mysqli_connect("localhost",'root','','first_db');
if($koneksi){
    echo "berhasil tersambung";
}else{
    echo "gagal tersambung";
}
?>