<?php
require_once 'config.php';
requireLogin();

// Get User's Pets
$stmt = $pdo->prepare("SELECT * FROM hewan WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$pets = $stmt->fetchAll();

if (count($pets) == 0) {
    setFlashData('error', 'Anda harus mendaftarkan hewan terlebih dahulu sebelum menitipkan.');
    redirect('pet_manage.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Pet Daycare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container animate-fade-in" style="max-width: 600px; margin-top: 4rem;">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 2rem;">Form Penitipan Hewan</h2>

            <form action="booking_process.php" method="POST" id="bookingForm">
                <div class="form-group">
                    <label>Pilih Hewan</label>
                    <select name="hewan_id" id="hewan_id" class="form-control" required>
                        <option value="">-- Pilih Hewan --</option>
                        <?php foreach ($pets as $pet): ?>
                            <option value="<?= $pet['id'] ?>">
                                <?= htmlspecialchars($pet['nama_hewan']) ?> (<?= htmlspecialchars($pet['jenis']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex gap-4">
                    <div class="form-group" style="flex: 1;">
                        <label>Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" id="tanggal_keluar" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Layanan Tambahan</label>
                    <div style="background: var(--bg-dark); padding: 1rem; border-radius: 0.5rem; border: 1px solid var(--border);">
                        <label style="display: inline-flex; align-items: center; margin-right: 1rem; margin-bottom: 0;">
                            <input type="checkbox" name="services[]" value="Grooming" style="margin-right: 0.5rem;"> Grooming (+50k)
                        </label>
                        <label style="display: inline-flex; align-items: center; margin-right: 1rem; margin-bottom: 0;">
                            <input type="checkbox" name="services[]" value="Antar Jemput" style="margin-right: 0.5rem;"> Antar-Jemput (+20k)
                        </label>
                        <label style="display: inline-flex; align-items: center; margin-bottom: 0;">
                            <input type="checkbox" name="services[]" value="Makanan Premium" style="margin-right: 0.5rem;"> Makanan Premium (+30k)
                        </label>
                    </div>
                </div>

                <div class="card" style="background: var(--bg-dark); margin-bottom: 1.5rem; text-align: center;">
                    <span class="text-muted">Estimasi Biaya</span>
                    <h2 id="totalDisplay" style="color: var(--success); margin: 0.5rem 0;">Rp 0</h2>
                </div>

                <input type="hidden" name="total_biaya_input" id="total_biaya_input">
                
                <div class="flex gap-4">
                    <a href="dashboard.php" class="btn btn-outline" style="flex: 1; text-align: center;">Batal</a>
                    <button type="submit" name="book" class="btn btn-primary" style="flex: 2;">Konfirmasi Booking</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const tglMasuk = document.getElementById('tanggal_masuk');
        const tglKeluar = document.getElementById('tanggal_keluar');
        const totalDisplay = document.getElementById('totalDisplay');
        const totalInput = document.getElementById('total_biaya_input');
        const checkboxes = document.querySelectorAll('input[name="services[]"]');

        function calculate() {
            if (tglMasuk.value && tglKeluar.value) {
                const start = new Date(tglMasuk.value);
                const end = new Date(tglKeluar.value);
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 

                if (diffDays > 0) {
                    let pricePerDay = 50000;
                    let total = diffDays * pricePerDay;

                    // Addons
                    checkboxes.forEach(cb => {
                        if (cb.checked) {
                            if (cb.value === 'Grooming') total += 50000;
                            if (cb.value === 'Antar Jemput') total += 20000;
                            if (cb.value === 'Makanan Premium') total += (30000 * diffDays);
                        }
                    });

                    totalDisplay.innerText = 'Rp ' + total.toLocaleString('id-ID');
                    totalInput.value = total;
                } else {
                    totalDisplay.innerText = 'Rp 0';
                }
            }
        }

        tglMasuk.addEventListener('change', calculate);
        tglKeluar.addEventListener('change', calculate);
        checkboxes.forEach(cb => cb.addEventListener('change', calculate));
    </script>
</body>
</html>
