<?php
session_start();
include 'includes/config.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

// Input Jadwal Baru (Hanya Ketua)
if (isset($_POST['add_schedule']) && $_SESSION['role'] === 'ketua') {
    $hari = $_POST['hari'];
    $matkul = $_POST['matkul'];
    $jam = $_POST['jam'];
    $ruang = $_POST['ruang'];
    mysqli_query($conn, "INSERT INTO jadwal_kuliah (hari, mata_kuliah, jam_mulai, ruangan) VALUES ('$hari', '$matkul', '$jam', '$ruang')");
}

$schedules = mysqli_query($conn, "SELECT * FROM jadwal_kuliah ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jam_mulai ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Kuliah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white p-6">
    <h2 class="text-xl font-bold mb-6 text-blue-500">📅 Jadwal Kuliah IF '26</h2>

    <?php if ($_SESSION['role'] === 'ketua'): ?>
    <form method="POST" class="bg-gray-900 p-4 rounded-2xl border border-gray-800 mb-8 space-y-3">
        <select name="hari" class="w-full bg-gray-800 p-2 rounded-lg">
            <option>Senin</option><option>Selasa</option><option>Rabu</option>
            <option>Kamis</option><option>Jumat</option><option>Sabtu</option>
        </select>
        <input type="text" name="matkul" placeholder="Mata Kuliah" class="w-full bg-gray-800 p-2 rounded-lg" required>
        <div class="flex gap-2">
            <input type="time" name="jam" class="bg-gray-800 p-2 rounded-lg flex-1" required>
            <input type="text" name="ruang" placeholder="Ruang" class="bg-gray-800 p-2 rounded-lg flex-1" required>
        </div>
        <button name="add_schedule" class="w-full bg-blue-600 p-2 rounded-lg font-bold">Tambah Jadwal</button>
    </form>
    <?php endif; ?>

    <div class="space-y-4">
        <?php while($j = mysqli_fetch_assoc($schedules)): ?>
        <div class="bg-gray-900 p-4 rounded-2xl border-l-4 border-blue-600">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-blue-400 font-bold"><?= $j['hari']; ?> • <?= substr($j['jam_mulai'], 0, 5); ?></p>
                    <h4 class="font-bold text-lg"><?= $j['mata_kuliah']; ?></h4>
                </div>
                <span class="bg-gray-800 px-3 py-1 rounded-full text-xs"><?= $j['ruangan']; ?></span>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    
    <a href="index.php" class="block text-center mt-8 text-gray-500">Kembali ke Beranda</a>
</body>
</html>