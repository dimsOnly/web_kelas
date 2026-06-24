<?php
session_start();
include 'includes/config.php';
if (isset($_POST['update_profile'])) {
    $user_id = $_SESSION['user_id'];
    if ($_FILES['avatar']['name'] != "") {
        $nama_file = time() . "_" . $_FILES['avatar']['name'];
        move_uploaded_file($_FILES['avatar']['tmp_name'], 'assets/img/' . $nama_file);
        mysqli_query($conn, "UPDATE users SET avatar = '$nama_file' WHERE id = '$user_id'");
    }
    header("Location: profile.php");
}
?>
<!-- Buat Form Sederhana di profile.php untuk upload ini -->