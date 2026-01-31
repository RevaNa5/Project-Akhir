<?php
require_once 'config.php';

$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$email = 'admin@pet.com';

try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    if ($stmt->execute([$hashed_password, $email])) {
        echo "<h1>Password Reset Berhasil!</h1>";
        echo "<p>Password untuk <b>$email</b> telah diubah menjadi: <b>$password</b></p>";
        echo "<p>Hash baru: $hashed_password</p>";
        echo "<a href='login.php'>Login Sekarang</a>";
    } else {
        echo "Gagal mengupdate password.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
