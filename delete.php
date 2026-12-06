<?php //lat_delete.php
$host="localhost";
$user="root";
$pass="";
$database="ujian_putrialfatunisa";

$link = mysqli_connect($host, $user, $pass, $database);
$hapus="delete from nama_kelas where no='$_GET[pilno]' ";
if ($dataquery=mysqli_query($link,$hapus)){
    echo "data sudah dihapus";
}  
?>