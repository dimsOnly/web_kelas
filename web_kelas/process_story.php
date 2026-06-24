<?php
session_start();
include 'includes/config.php';

if (isset($_POST['post_story'])) {
    $user_id = $_SESSION['user_id'];
    $type = $_POST['type'];
    $content = "";

    if ($type == 'note') {
        $content = mysqli_real_escape_string($conn, $_POST['note_text']);
    } else {
        // Logika Upload Foto
        $namaFile = $_FILES['file_story']['name'];
        $tmpName = $_FILES['file_story']['tmp_name'];
        
        // Buat nama unik agar tidak bentrok
        $namaFileBaru = time() . '_' . $namaFile;
        move_uploaded_file($tmpName, 'assets/stories/' . $namaFileBaru);
        $content = $namaFileBaru;
    }

    $query = "INSERT INTO stories (user_id, type, content) VALUES ('$user_id', '$type', '$content')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Gagal upload: " . mysqli_error($conn);
    }
}
?>