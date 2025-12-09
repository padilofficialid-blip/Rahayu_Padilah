<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    if(!$stmt) { die("Prepare failed: " . $koneksi->error); }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head> <title>Edit Absensi</title> </head>
<body>
    <h1>Edit Data Absensi</h1>
    <form method="POST" action="proses_edit.php" enctype="multipart/form-data">
        <!-- tampilkan field ID yang dapat diubah, simpan id lama juga -->
         
        <label>Nama Mahasiswa</label><br>
        <input type="text" name="nama_mahasiswa" value="<?php echo htmlspecialchars($data['nama_mahasiswa']); ?>" required><br><br>
        <label>NPM</label><br>
        <input type="text" name="npm" value="<?php echo htmlspecialchars($data['npm']); ?>" required><br><br>
        <label>Kelas</label><br>
        <input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas']); ?>" required><br><br>
        <label>Status Kehadiran</label><br>
        <input type="text" name="status_kehadiran" value="<?php echo htmlspecialchars($data['status_kehadiran']); ?>" required><br><br>
        <label>Bukti Foto Saat Ini</label><br>
        <img src="gambar/<?php echo htmlspecialchars($data['bukti_foto']); ?>" style="width: 120px;"><br><br>
        <label>Ganti Bukti Foto</label><br>
        <input type="file" name="bukti_foto"><br><br>
        <button type="submit">Update Data</button>
    </form>
</body>
</html>