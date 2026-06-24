<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Kirim Pesan
if (isset($_POST['send'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    if (!empty($msg)) {
        mysqli_query($conn, "INSERT INTO messages (sender_id, message) VALUES ('$user_id', '$msg')");
        header("Location: global_chat.php");
        exit;
    }
}

$all_messages = mysqli_query($conn, "SELECT m.*, u.username, u.avatar FROM messages m 
                                    JOIN users u ON m.sender_id = u.id 
                                    ORDER BY m.created_at ASC LIMIT 100");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Chat IF '26</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white flex flex-col h-screen">

    <!-- Header Chat -->
    <div class="p-4 bg-gray-900 border-b border-gray-800 flex justify-between items-center sticky top-0 z-10">
        <div class="flex items-center gap-3">
            <a href="index.php" class="text-gray-400">←</a>
            <div>
                <h2 class="font-bold text-sm">Grup Informatika '26</h2>
                <p class="text-[10px] text-green-500">● Online</p>
            </div>
        </div>
        <!-- FITUR CALL & VIDEO CALL -->
        <div class="flex gap-5 text-gray-400">
            <button onclick="startCall('voice')" class="hover:text-blue-500 transition text-xl">📞</button>
            <button onclick="startCall('video')" class="hover:text-blue-500 transition text-xl">📹</button>
        </div>
    </div>

    <!-- Message Area -->
    <div id="chatBox" class="flex-1 overflow-y-auto p-4 space-y-4">
        <?php while($m = mysqli_fetch_assoc($all_messages)): ?>
            <div class="flex <?php echo ($m['sender_id'] == $user_id) ? 'justify-end' : 'justify-start'; ?>">
                <div class="flex flex-col <?php echo ($m['sender_id'] == $user_id) ? 'items-end' : 'items-start'; ?> max-w-[80%]">
                    <?php if($m['sender_id'] != $user_id): ?>
                        <span class="text-[10px] text-gray-500 mb-1 ml-2">@<?= $m['username']; ?></span>
                    <?php endif; ?>
                    
                    <div class="p-3 rounded-2xl shadow-lg <?php echo ($m['sender_id'] == $user_id) ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-gray-800 text-gray-200 rounded-tl-none'; ?>">
                        <p class="text-sm leading-relaxed"><?= $m['message']; ?></p>
                        <p class="text-[9px] mt-1 opacity-50 text-right"><?= date('H:i', strtotime($m['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Input Area -->
    <form method="POST" class="p-4 bg-gray-900 border-t border-gray-800 flex gap-2">
        <input type="text" name="message" placeholder="Tulis pesan..." class="flex-1 bg-gray-800 border border-gray-700 rounded-full px-5 py-3 outline-none focus:border-blue-500 text-sm" autocomplete="off" required>
        <button type="submit" name="send" class="bg-blue-600 w-12 h-12 rounded-full flex items-center justify-center hover:bg-blue-700 transition shadow-lg">
            ✈️
        </button>
    </form>

    <script>
        const chatBox = document.getElementById('chatBox');
        chatBox.scrollTop = chatBox.scrollHeight;

        function startCall(type) {
            const mode = type === 'video' ? 'Video Call' : 'Voice Call';
            alert(`Menghubungkan ${mode}...\n\nFitur ini memerlukan integrasi WebRTC (seperti Jitsi/Agora) untuk koneksi real-time antar perangkat.`);
        }
    </script>
</body>
</html>