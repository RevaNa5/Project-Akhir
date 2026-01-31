<?php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Handle Delete
if (isset($_POST['delete_pet'])) {
    $pet_id = $_POST['pet_id'];
    $stmt = $pdo->prepare("DELETE FROM hewan WHERE id = ? AND user_id = ?");
    $stmt->execute([$pet_id, $user_id]);
    setFlashData('success', 'Hewan berhasil dihapus.');
    header("Location: data_hewan.php");
    exit;
}

// Get Pets
$stmt = $pdo->prepare("SELECT * FROM hewan WHERE user_id = ?");
$stmt->execute([$user_id]);
$pets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Hewan - PetDaycare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container flex justify-between items-center">
            <a href="index.php" class="nav-brand"><span>🐾</span> PetDaycare</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="auth_process.php?logout=true" class="btn btn-outline" style="margin-left: 1rem;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 2rem;">
        
        <div class="breadcrumb animate-slide">
            <a href="dashboard.php">Dashboard</a> <span>/</span> <span style="color: var(--text-muted);">Data Hewan</span>
        </div>

        <div class="flex justify-between items-center" style="margin-bottom: 2rem;">
            <h2 class="animate-slide" style="animation-delay: 0.1s;">🐶 Hewan Kesayangan</h2>
            <a href="pet_manage.php" class="btn btn-primary animate-slide" style="animation-delay: 0.1s;">+ Tambah Hewan</a>
        </div>

        <?php 
        $flash = getFlashData();
        if ($flash): ?>
            <div class="toast toast-success"><?= $flash['message'] ?></div>
        <?php endif; ?>

        <div class="grid">
            <?php foreach ($pets as $key => $p): ?>
            <div class="card animate-slide" style="animation-delay: <?= 0.1 + ($key * 0.1) ?>s;">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <div style="width: 60px; height: 60px; background: #e3f2fd; color: var(--secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                            <?= substr($p['jenis'], 0, 1) ?>
                        </div>
                        <div>
                            <h3 style="margin: 0;"><?= htmlspecialchars($p['nama_hewan']) ?></h3>
                            <p style="margin: 0; font-size: 0.9rem;"><?= htmlspecialchars($p['jenis']) ?> • <?= htmlspecialchars($p['ras']) ?></p>
                        </div>
                    </div>
                    <div style="background: #f8fafc; padding: 0.2rem 0.6rem; border-radius: 8px; font-size: 0.8rem; font-weight: 600;">
                        <?= $p['umur'] ?> Thn
                    </div>
                </div>
                
                <hr style="border: 0; border-top: 1px solid #f1f5f9; margin: 1.5rem 0;">

                <div class="flex justify-between items-center">
                    <a href="pet_manage.php?edit=<?= $p['id'] ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Edit</a>
                    <button class="btn btn-outline" onclick="openDeleteModal(<?= $p['id'] ?>)" style="padding: 0.5rem 1rem; font-size: 0.9rem; border-color: var(--danger); color: var(--danger);">Hapus</button>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (empty($pets)): ?>
                <div class="card" style="grid-column: 1 / -1; text-align: center; color: var(--text-muted);">
                    Belum ada hewan yang didaftarkan.
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- Delete Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal">
            <h3 style="color: var(--danger);">Hapus Hewan?</h3>
            <p>Data yang dihapus tidak dapat dikembalikan.</p>
            <div class="flex justify-center gap-4" style="margin-top: 2rem;">
                <button onclick="closeDeleteModal()" class="btn btn-outline" style="border:none; color: var(--text-muted);">Batal</button>
                <form action="" method="POST">
                    <input type="hidden" name="pet_id" id="modalPetId">
                    <button type="submit" name="delete_pet" class="btn btn-primary" style="background: var(--danger);">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('deleteModal');
        const modalInput = document.getElementById('modalPetId');

        function openDeleteModal(id) {
            modalInput.value = id;
            modal.classList.add('open');
        }

        function closeDeleteModal() {
            modal.classList.remove('open');
        }

        // Close on click outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeDeleteModal();
        });
    </script>
</body>
</html>
