<?php
include 'koneksi.php';

$old_id = isset($_POST['old_id']) ? (int)$_POST['old_id'] : null;
$new_id = isset($_POST['id']) ? (int)$_POST['id'] : $old_id;
$nama_mahasiswa = $_POST['nama_mahasiswa'] ?? '';
$npm = $_POST['npm'] ?? '';
$kelas = $_POST['kelas'] ?? '';
$status_kehadiran = $_POST['status_kehadiran'] ?? '';
$bukti_foto = $_FILES['bukti_foto']['name'] ?? '';

if ($old_id === null) {
    die("ID lama tidak ditemukan.");
}

// KONDISI 1: Jika user mengganti foto
if($bukti_foto != "") {
    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $x = explode('.', $bukti_foto);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];
    $angka_acak = rand(1,999);
    $nama_foto_baru = $angka_acak.'-'.$bukti_foto; 

    if(in_array($ekstensi, $ekstensi_diperbolehkan) === true)  {
        if(move_uploaded_file($file_tmp, 'gambar/'.$nama_foto_baru)) {
            $query = "UPDATE absensi_ukri SET id = ?, nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ?, bukti_foto = ? WHERE id = ?";
            $stmt = $koneksi->prepare($query);
            
            if(!$stmt) {
                die("Prepare failed: " . $koneksi->error);
            }
            
            // "isssssi" = i (new_id), s, s, s, s, s (foto), i (old_id)
            $stmt->bind_param("isssssi", $new_id, $nama_mahasiswa, $npm, $kelas, $status_kehadiran, $nama_foto_baru, $old_id);
            
            if($stmt->execute()){
                echo "<script>alert('Data berhasil diubah.');window.location='index.php';</script>";
            } else {
                die ("Gagal update: " . $stmt->error);
            }
            $stmt->close();
        } else {
            echo "<script>alert('Gagal mengunggah file.');window.location='edit.php?id=" . htmlspecialchars($old_id) . "';</script>";
        }
    } else {     
        echo "<script>alert('Ekstensi salah.');window.location='edit.php?id=" . htmlspecialchars($old_id) . "';</script>";
    }
} else {
    $query = "UPDATE absensi_ukri SET id = ?, nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ? WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    
    if(!$stmt) {
        die("Prepare failed: " . $koneksi->error);
    }
    
    // "issssi" = i (new_id), s, s, s, s, i (old_id) = 6 parameter
    $stmt->bind_param("issssi", $new_id, $nama_mahasiswa, $npm, $kelas, $status_kehadiran, $old_id);
    
    if($stmt->execute()){
        echo "<script>alert('Data berhasil diubah.');window.location='index.php';</script>";
    } else {
        die ("Gagal update: " . $stmt->error);
    }
    $stmt->close();
}
?>