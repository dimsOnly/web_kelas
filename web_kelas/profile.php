<?php
session_start();
include 'includes/config.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];

// Proses Update Foto Profil
if (isset($_POST['update_avatar'])) {
    $nama_file = $_FILES['avatar']['name'];
    $tmp_name = $_FILES['avatar']['tmp_name'];
    $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_baru = "user_" . $user_id . "_" . time() . "." . $ekstensi;

    if (move_uploaded_file($tmp_name, 'assets/img/' . $nama_baru)) {
        mysqli_query($conn, "UPDATE users SET avatar = '$nama_baru' WHERE id = '$user_id'");
        echo "<script>alert('Foto profil diperbarui!'); window.location='profile.php';</script>";
    }
}

$q = mysqli_query($conn, "SELECT u.*, w.nama_lengkap FROM users u JOIN student_whitelist w ON u.nim = w.nim WHERE u.id = '$user_id'");
$user = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white p-6">
    <div class="max-w-md mx-auto bg-gray-900 rounded-3xl border border-gray-800 p-6 text-center">
        <form action="" method="POST" enctype="multipart/form-data" class="mb-6">
            <div class="relative inline-block">
                <img src="assets/img/<?= $user['avatar'] ?? 'default.png'; ?>" class="w-32 h-32 rounded-full object-cover border-4 border-blue-500 mx-auto">
                <label class="absolute bottom-0 right-0 bg-blue-600 p-2 rounded-full cursor-pointer border-2 border-gray-900">
                    📷 <input type="file" name="avatar" class="hidden" onchange="this.form.submit()">
                    <input type="hidden" name="update_avatar">
                </label>
            </div>
        </form>
        
        <h2 class="text-2xl font-bold"><?= $user['nama_lengkap']; ?></h2>
        <p class="text-blue-500 text-sm mb-6">@<?= $user['username']; ?> • <?= strtoupper($user['role']); ?></p>

        <div class="bg-gray-800 rounded-2xl p-4 text-left space-y-4">
            <div>
                <p class="text-xs text-gray-500 uppercase">NIM Mahasiswa</p>
                <p class="font-mono"><?= $user['nim']; ?></p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Status Akun</p>
                <p class="text-green-400 font-bold">Aktif Terverifikasi</p>
            </div>
        </div>

        <a href="logout.php" class="block w-full mt-6 bg-red-600/20 text-red-500 p-4 rounded-2xl font-bold border border-red-500/50">Keluar Akun</a>
        <a href="index.php" class="block mt-4 text-gray-500 text-sm">Kembali ke Beranda</a>
    </div>
</body>
</html>