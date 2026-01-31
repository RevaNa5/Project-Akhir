<?php
require_once 'config.php';
requireAdmin();

if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE penitipan SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    redirect('admin_booking.php');
}

if (isset($_POST['update_laporan'])) {
    $id = $_POST['id'];
    $laporan = $_POST['laporan'];

    $stmt = $pdo->prepare("UPDATE penitipan SET laporan_harian = ? WHERE id = ?");
    $stmt->execute([$laporan, $id]);
    redirect('admin_dashboard.php');
}
?>
