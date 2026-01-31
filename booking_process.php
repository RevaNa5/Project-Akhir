<?php
require_once 'config.php';
requireLogin();

if (isset($_POST['book'])) {
    $user_id = $_SESSION['user_id'];
    $hewan_id = $_POST['hewan_id'];
    $tgl_masuk = $_POST['tanggal_masuk'];
    $tgl_keluar = $_POST['tanggal_keluar'];
    $total_biaya = $_POST['total_biaya_input'];
    
    // Process Services
    $layanan = '';
    if (isset($_POST['services'])) {
        $layanan = implode(', ', $_POST['services']);
    }

    // Calculate duration for detail
    $d1 = new DateTime($tgl_masuk);
    $d2 = new DateTime($tgl_keluar);
    $interval = $d1->diff($d2);
    $durasi = $interval->days;
    if ($durasi < 1) $durasi = 1;

    try {
        $pdo->beginTransaction();

        // 1. Insert Penitipan
        $stmt = $pdo->prepare("INSERT INTO penitipan (user_id, tanggal_masuk, tanggal_keluar, status, layanan_tambahan, total_biaya) VALUES (?, ?, ?, 'menitipkan', ?, ?)");
        $stmt->execute([$user_id, $tgl_masuk, $tgl_keluar, $layanan, $total_biaya]);
        $penitipan_id = $pdo->lastInsertId();

        // 2. Insert Detail
        $stmt = $pdo->prepare("INSERT INTO detail_penitipan (penitipan_id, hewan_id, harga_per_hari, durasi) VALUES (?, ?, ?, ?)");
        $stmt->execute([$penitipan_id, $hewan_id, 50000, $durasi]);

        $pdo->commit();
        setFlashData('success', 'Berhasil booking! Silakan datang ke lokasi.');
        redirect('dashboard.php');

    } catch (Exception $e) {
        $pdo->rollBack();
        setFlashData('error', 'Gagal booking: ' . $e->getMessage());
        redirect('booking.php');
    }
}
?>
