<?php
/* Mencoba membuat koneksi ke server MySQL */
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_putrialfatunisa";

$link = mysqli_connect($host, $user, $pass, $database);

if (isset($_GET['kode'])) {
    $bacatab = "SELECT * FROM nama_kelas WHERE kode = '".$_GET['kode']."'";
} else {
    $bacatab = "SELECT * FROM nama_kelas";
}


if ($result = mysqli_query($link, $bacatab)) {

    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>no</th>";
        echo "<th>kode</th>";
        echo "<th>kompetensi</th>";
        echo "<th>nis</th>";
        echo "<th>nama</th>";
        echo "<th>tahun_angkatan</th>";
         echo "<th>file_foto</th>";
        echo "</tr>";

        

        while($row = mysqli_fetch_array($result)){
                    echo "<tr>
                            <td> $row[0] </td>
                            <td> $row[1] </td>
                            <td> $row[2] </td>
                            <td> $row[3] </td>
                            <td> $row[4] </td>
                            <td> $row[5] </td>
                            <td><img src='uploads/" . $row[6] . "' width='50' height='50'></td>
                            <td> <a href='delete.php?pilno=" . $row[0] . "'> delete </td>
                        </tr>";
                        }
    }
        

        echo "</table>";

        mysqli_free_result($result);

    } 
    
?>