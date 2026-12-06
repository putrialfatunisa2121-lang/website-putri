
<?php
$conn = mysqli_connect("localhost", "root", "", "ujian_putrialfatunisa");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil data dari form
$data_kompetensi = explode("|", $_POST['kompetensi'] ?? '');
$kode = $data_kompetensi[0] ?? '';
$kompetensi = $data_kompetensi[1] ?? '';

$nis = $_POST['nis'] ?? '';
$nama = $_POST['nama'] ?? '';
$tahun_angkatan = (int) ($_POST['tahun_angkatan'] ?? 0);

// Memeriksa upload foto
if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    die("Foto belum dipilih atau gagal diupload.");
}

$file_foto = basename($_FILES['foto']['name']);
$tmp = $_FILES['foto']['tmp_name'];

// Membuat folder uploads jika belum ada
if (!is_dir("uploads")) {
    mkdir("uploads", 0777, true);
}

$tujuan = "uploads/" . $file_foto;

if (move_uploaded_file($tmp, $tujuan)) {

    $stmt = mysqli_prepare($conn, "INSERT INTO nama_kelas
    (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
    VALUES (?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "ssssis",
        $kode, $kompetensi, $nis, $nama,
        $tahun_angkatan, $file_foto
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Data sudah tersimpan.";
    } else {
        echo "Gagal simpan: " . mysqli_error($conn);
    }

} else {
    echo "Upload file gagal.";
}
?>
