<?php
session_start();
include 'includes/config.php';

if ($_SESSION['role'] !== 'ketua') { header("Location: index.php"); exit; }

$list_izin = mysqli_query($conn, "SELECT i.*, u.username FROM izin_siswa i 
                                  JOIN users u ON i.user_id = u.id 
                                  ORDER BY i.created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Izin Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white p-6">
    <h2 class="text-2xl font-bold mb-6 text-blue-500 text-center">Rekap Absensi & Izin</h2>
    <div class="max-w-2xl mx-auto space-y-4">
        <?php while($iz = mysqli_fetch_assoc($list_izin)): ?>
            <div class="bg-gray-900 p-4 rounded-xl border border-gray-800">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-lg text-white">@<?= $iz['username']; ?></span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold <?= $iz['tipe_izin'] == 'Sakit' ? 'bg-red-500/20 text-red-500' : 'bg-yellow-500/20 text-yellow-500'; ?>">
                        <?= $iz['tipe_izin']; ?>
                    </span>
                </div>
                <p class="text-sm text-gray-400 mb-2">"<?= $iz['alasan']; ?>"</p>
                <p class="text-[10px] text-gray-600"><?= date('d F Y - H:i', strtotime($iz['created_at'])); ?></p>
            </div>
        <?php endwhile; ?>
        <a href="index.php" class="block text-center text-blue-500 mt-4 underline text-sm">Kembali ke Dashboard</a>
    </div>
</body>
</html>