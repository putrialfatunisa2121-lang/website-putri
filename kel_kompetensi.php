<?php
if (!isset($link)) {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $database = "ujian_putrialfatunisa";
    $link = mysqli_connect($host, $user, $pass, $database);
}

echo "<table border='1' width='180' height='200' cellspacing='0' cellpadding='0'>";
echo "<tr>";
echo "<td align='center' style='vertical-align: middle;'>";

$databaris = "SELECT * FROM kategori_kelompok";

if ($result = mysqli_query($link, $databaris)){
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_array($result)){
            echo "<a href='?kode=".$row[1]."'>".$row[2]."</a> <br><br>";
        }
    }
}

echo "</td>";
echo "</tr>";
echo "</table>";
?>