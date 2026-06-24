<?php
session_start();
include 'includes/config.php';

// Proteksi: Hanya Ketua Kelas yang boleh masuk
if ($_SESSION['role'] !== 'ketua') {
    echo "<script>alert('Hanya Ketua Kelas yang bisa akses halaman ini!'); window.location='index.php';</script>";
    exit;
}

if (isset($_POST['submit_info'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    
    // Kita buat tabel info jika belum ada (otomatis)
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS info_kelas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(100),
        isi TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    mysqli_query($conn, "INSERT INTO info_kelas (judul, isi) VALUES ('$judul', '$isi')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Post Info Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white p-6">
    <div class="max-w-md mx-auto bg-gray-900 p-6 rounded-2xl border border-gray-800">
        <h2 class="text-xl font-bold mb-4 text-blue-500 text-center">Update Info / Tugas</h2>
        <form method="POST" class="space-y-4">
            <input type="text" name="judul" placeholder="Judul (Contoh: Tugas Kalkulus)" class="w-full p-3 bg-gray-800 rounded-lg outline-none border border-gray-700 focus:border-blue-500" required>
            <textarea name="isi" placeholder="Detail informasi..." class="w-full p-3 bg-gray-800 rounded-lg border border-gray-700 h-32 outline-none focus:border-blue-500" required></textarea>
            <button name="submit_info" class="w-full bg-blue-600 p-3 rounded-xl font-bold">Siarkan ke Kelas</button>
            <a href="index.php" class="block text-center text-sm text-gray-500 mt-2">Kembali</a>
        </form>
    </div>
</body>
</html>