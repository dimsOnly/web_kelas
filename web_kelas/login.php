<?php
session_start();
include 'includes/config.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        
        // Verifikasi password yang di-hash
        if (password_verify($password, $row['password'])) {
            // Simpan data user ke Session agar bisa diakses di semua halaman
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['nim'] = $row['nim'];

            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Web Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex justify-center items-center h-screen">
    <div class="bg-gray-800 p-8 rounded-2xl shadow-2xl w-full max-w-md border border-gray-700">
        <h2 class="text-3xl font-bold mb-2 text-center text-blue-500">Selamat Datang</h2>
        <p class="text-gray-400 text-center mb-6 text-sm">Masuk ke platform komunitas kelas</p>

        <?php if (isset($error)) : ?>
            <p class="text-red-500 text-center mb-4 text-sm font-bold italic">Username atau Password salah!</p>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4">
                <label class="block text-sm mb-2 text-gray-400">Username</label>
                <input type="text" name="username" class="w-full p-3 bg-gray-900 rounded-lg border border-gray-700 focus:border-blue-500 outline-none" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm mb-2 text-gray-400">Password</label>
                <input type="password" name="password" class="w-full p-3 bg-gray-900 rounded-lg border border-gray-700 focus:border-blue-500 outline-none" required>
            </div>
            <button type="submit" name="login" class="w-full bg-blue-600 hover:bg-blue-700 p-3 rounded-lg font-bold transition mb-4">Masuk</button>
            <p class="text-center text-sm text-gray-400">Belum punya akun? <a href="register.php" class="text-blue-500 hover:underline">Daftar di sini</a></p>
        </form>
    </div>
</body>
</html>