<?php
require_once 'config.php';

echo "<body style='font-family: sans-serif; background: #0f172a; color: #fff; padding: 2rem;'>";
echo "<h1>🔙 Reverting to Original Database</h1>";

$sqlFile = 'database.sql';

if (!file_exists($sqlFile)) {
    die("<h3 style='color:red'>File database.sql tidak ditemukan.</h3>");
}

$sql = file_get_contents($sqlFile);

function removeComments($sql) {
    $lines = explode("\n", $sql);
    $cleanSql = "";
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if (strpos($trimmed, '--') === 0) {
            $cleanSql .= "\n"; 
            continue; 
        }
        $cleanSql .= $line . "\n"; 
    }
    return $cleanSql;
}

$cleanSql = removeComments($sql);
$queries = explode(';', $cleanSql);

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    foreach ($queries as $query) {
        $query = trim($query);
        if (empty($query)) continue;
        
        try {
            $pdo->exec($query);
            echo "<div style='color: #4ade80;'>✓ Executed.</div>";
        } catch (PDOException $e) {
            if (strpos($query, 'DROP TABLE') === false) {
                 echo "<div style='color: #f87171;'>❌ Error: " . $e->getMessage() . "</div>";
            }
        }
    }
    
    // Fix Passwords
    $passAdmin = password_hash('admin123', PASSWORD_DEFAULT);
    $passUser = password_hash('password', PASSWORD_DEFAULT);
    
    $pdo->prepare("UPDATE users SET password = ? WHERE id = 1")->execute([$passAdmin]);
    $pdo->prepare("UPDATE users SET password = ? WHERE id = 2")->execute([$passUser]);
    
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    echo "<h2>✅ Restore Complete!</h2>";
    echo "<p>User: <b>andi@email.com</b> / <b>password</b></p>";
    echo "<p>Admin: <b>admin@pet.com</b> / <b>admin123</b></p>";
    echo "<a href='login.php' style='color: #6366f1; font-weight: bold; font-size: 1.2rem;'>Go to Login</a>";

} catch (Exception $e) {
    die("Critical Error: " . $e->getMessage());
}
echo "</body>";
?>
