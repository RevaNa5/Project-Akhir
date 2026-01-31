<?php
require_once 'config.php';
requireLogin();

if (isset($_POST['add'])) {
    $nama = $_POST['nama_hewan'];
    $jenis = $_POST['jenis'];
    $ras = $_POST['ras'];
    $umur = $_POST['umur'];
    $catatan = $_POST['catatan'];
    $alergi = $_POST['alergi'];
    $vaksin = $_POST['riwayat_vaksin'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO hewan (user_id, nama_hewan, jenis, ras, umur, catatan, alergi, riwayat_vaksin) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$user_id, $nama, $jenis, $ras, $umur, $catatan, $alergi, $vaksin])) {
        setFlashData('success', 'Hewan berhasil ditambahkan!');
    } else {
        setFlashData('error', 'Gagal menambah data.');
    }
    redirect('data_hewan.php');
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_hewan'];
    $jenis = $_POST['jenis'];
    $ras = $_POST['ras'];
    $umur = $_POST['umur'];
    $catatan = $_POST['catatan'];
    $alergi = $_POST['alergi'];
    $vaksin = $_POST['riwayat_vaksin'];
    $user_id = $_SESSION['user_id'];

    // Ensure user owns the pet
    $stmt = $pdo->prepare("UPDATE hewan SET nama_hewan=?, jenis=?, ras=?, umur=?, catatan=?, alergi=?, riwayat_vaksin=? WHERE id=? AND user_id=?");
    if ($stmt->execute([$nama, $jenis, $ras, $umur, $catatan, $alergi, $vaksin, $id, $user_id])) {
        setFlashData('success', 'Data hewan diperbarui!');
    } else {
        setFlashData('error', 'Gagal memperbarui data.');
    }
    redirect('data_hewan.php');
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("DELETE FROM hewan WHERE id=? AND user_id=?");
    if ($stmt->execute([$id, $user_id])) {
        setFlashData('success', 'Data hewan dihapus.');
    } else {
        setFlashData('error', 'Gagal menghapus data.');
    }
    redirect('data_hewan.php');
}
?>
