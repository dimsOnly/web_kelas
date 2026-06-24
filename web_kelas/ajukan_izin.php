<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if (isset($_POST['kirim_izin'])) {
    $user_id = $_SESSION['user_id'];
    $tipe = $_POST['tipe_izin'];
    $alasan = mysqli_real_escape_string($conn, $_POST['alasan']);
    
    // Upload bukti foto (opsional)
    $foto = "";
    if ($_FILES['bukti']['name'] != "") {
        $foto = time() . "_" . $_FILES['bukti']['name'];
        move_uploaded_file($_FILES['bukti']['tmp_name'], 'assets/img/' . $foto);
    }

    mysqli_query($conn, "INSERT INTO izin_siswa (user_id, tipe_izin, alasan, bukti_foto) VALUES ('$user_id', '$tipe', '$alasan', '$foto')");
    echo "<script>alert('Izin berhasil dikirim!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Izin - Web Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white p-6">
    <div class="max-w-md mx-auto bg-gray-900 p-6 rounded-2xl border border-gray-800 shadow-xl">
        <h2 class="text-xl font-bold mb-6 text-blue-500 text-center">Formulir Izin / Sakit</h2>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm text-gray-400 mb-1">Tipe Izin</label>
                <select name="tipe_izin" class="w-full p-3 bg-gray-800 rounded-lg outline-none border border-gray-700 focus:border-blue-500">
                    <option value="Sakit">Sakit</option>
                    <option value="Izin">Izin (Ada Keperluan)</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1">Alasan / Keterangan</label>
                <textarea name="alasan" class="w-full p-3 bg-gray-800 rounded-lg border border-gray-700 h-24 outline-none focus:border-blue-500" placeholder="Jelaskan alasanmu..." required></textarea>
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1">Bukti Foto (Surat Dokter/Lainnya)</label>
                <input type="file" name="bukti" class="w-full p-2 bg-gray-800 rounded-lg border border-gray-700">
            </div>
            <button name="kirim_izin" class="w-full bg-blue-600 p-3 rounded-xl font-bold hover:bg-blue-700 transition">Kirim Laporan</button>
            <a href="index.php" class="block text-center text-sm text-gray-500 mt-2">Batal</a>
        </form>
    </div>
</body>
</html>