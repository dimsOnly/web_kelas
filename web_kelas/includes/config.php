<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kelas_kita";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Fungsi untuk update Streak (Akan kita gunakan nanti di Dashboard)
function updateStreak($user_id, $conn) {
    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime("-1 days"));
    
    $q = mysqli_query($conn, "SELECT last_activity, streak_count FROM users WHERE id = '$user_id'");
    $d = mysqli_fetch_assoc($q);
    
    if ($d['last_activity'] == $yesterday) {
        mysqli_query($conn, "UPDATE users SET streak_count = streak_count + 1, last_activity = '$today' WHERE id = '$user_id'");
    } elseif ($d['last_activity'] != $today) {
        mysqli_query($conn, "UPDATE users SET streak_count = 1, last_activity = '$today' WHERE id = '$user_id'");
    }
}
?>