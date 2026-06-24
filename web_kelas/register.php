<?php
include 'includes/config.php';

if (isset($_POST['register'])) {
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 1. Cek apakah NIM ada di daftar 49 mahasiswa
    $cek_whitelist = mysqli_query($conn, "SELECT * FROM student_whitelist WHERE nim = '$nim'");
    
    if (mysqli_num_rows($cek_whitelist) == 0) {
        echo "<script>alert('NIM kamu tidak terdaftar di kelas ini!');</script>";
    } else {
        // 2. Cek apakah NIM sudah pernah daftar akun sebelumnya
        $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE nim = '$nim'");
        if (mysqli_num_rows($cek_user) > 0) {
            echo "<script>alert('NIM ini sudah punya akun!');</script>";
        } else {
            // 3. Jika aman, masukkan ke tabel users
            $query = "INSERT INTO users (nim, username, password, role) VALUES ('$nim', '$username', '$password', 'anggota')";
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Berhasil Daftar! Silakan Login.'); window.location='login.php';</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex justify-center items-center h-screen">
    <div class="bg-gray-800 p-8 rounded-2xl shadow-2xl w-full max-w-md border border-gray-700">
        <h2 class="text-3xl font-bold mb-6 text-center text-blue-500">Gabung Kelas</h2>
        <form method="POST">
            <div class="mb-4">
                <label class="block text-sm mb-2 text-gray-400">NIM Mahasiswa</label>
                <input type="text" name="nim" class="w-full p-3 bg-gray-900 rounded-lg border border-gray-700 focus:border-blue-500 outline-none" placeholder="Contoh: 25010110xxx" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-2 text-gray-400">Username</label>
                <input type="text" name="username" class="w-full p-3 bg-gray-900 rounded-lg border border-gray-700 focus:border-blue-500 outline-none" placeholder="Username keren kamu" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm mb-2 text-gray-400">Password</label>
                <input type="password" name="password" class="w-full p-3 bg-gray-900 rounded-lg border border-gray-700 focus:border-blue-500 outline-none" placeholder="••••••••" required>
            </div>
            <button type="submit" name="register" class="w-full bg-blue-600 hover:bg-blue-700 p-3 rounded-lg font-bold transition">Daftar Sekarang</button>
        </form>
    </div>
</body>
</html>