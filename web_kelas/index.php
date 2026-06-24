<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Update Streak
updateStreak($user_id, $conn);

// Ambil data user
$get_user = mysqli_query($conn, "SELECT streak_count, avatar FROM users WHERE id = '$user_id'");
$u = mysqli_fetch_assoc($get_user);

// Ambil Stories terbaru (24 jam terakhir)
$stories = mysqli_query($conn, "SELECT s.*, u.username, u.avatar 
                                FROM stories s 
                                JOIN users u ON s.user_id = u.id 
                                WHERE s.created_at >= NOW() - INTERVAL 1 DAY
                                ORDER BY s.created_at DESC");

// Ambil Pengumuman
$announcements = mysqli_query($conn, "SELECT * FROM info_kelas ORDER BY created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informatika '26 - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .story-ring { padding: 2px; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); }
    </style>
</head>
<body class="bg-gray-950 text-white pb-24">

    <!-- Header -->
    <nav class="p-4 flex justify-between items-center border-b border-gray-800 bg-gray-900/50 backdrop-blur-lg sticky top-0 z-50">
        <h1 class="text-xl font-black text-blue-500 italic">IF '26</h1>
        <div class="flex items-center gap-3">
             <div class="flex items-center gap-1 bg-orange-600/20 px-3 py-1 rounded-full border border-orange-600/50">
                <span class="text-sm">🔥</span>
                <span class="text-orange-500 font-bold text-xs"><?= $u['streak_count']; ?></span>
            </div>
            <a href="profile.php">
                <img src="assets/img/<?= $u['avatar'] ?? 'default.png'; ?>" class="w-8 h-8 rounded-full border border-gray-700 object-cover">
            </a>
        </div>
    </nav>

    <!-- Instagram Style Stories dengan Thumbnail Otomatis -->
    <div class="p-4 overflow-x-auto no-scrollbar border-b border-gray-900">
        <div class="flex gap-5">
            <!-- Add Story -->
            <div class="flex-shrink-0 text-center">
                <a href="upload_story.php" class="relative block">
                    <div class="w-16 h-16 rounded-full bg-gray-800 border border-gray-700 flex items-center justify-center mb-1">
                        <span class="text-2xl text-blue-500">+</span>
                    </div>
                    <p class="text-[10px] text-gray-500">Cerita</p>
                </a>
            </div>

            <!-- List Stories -->
            <?php while($s = mysqli_fetch_assoc($stories)): ?>
            <div class="flex-shrink-0 text-center cursor-pointer" 
                 onclick="openStory('<?= $s['type']; ?>', '<?= $s['content']; ?>', '<?= $s['username']; ?>')">
                <div class="w-16 h-16 rounded-full story-ring mb-1">
                    <div class="bg-gray-950 rounded-full p-[2px] h-full w-full overflow-hidden">
                        <?php if($s['type'] == 'image'): ?>
                            <img src="assets/stories/<?= $s['content']; ?>" class="w-full h-full rounded-full object-cover">
                        <?php elseif($s['type'] == 'video'): ?>
                            <video src="assets/stories/<?= $s['content']; ?>" class="w-full h-full rounded-full object-cover"></video>
                        <?php else: ?>
                            <div class="w-full h-full rounded-full bg-blue-600 flex items-center justify-center text-[8px] p-1 text-center font-bold">
                                <?= substr($s['content'], 0, 15); ?>...
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <p class="text-[10px] text-gray-300 truncate w-16"><?= $s['username']; ?></p>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Mading & Tools Ketua -->
    <main class="p-4 space-y-6">
        
        <?php if($role === 'ketua'): ?>
        <section class="grid grid-cols-2 gap-3">
            <a href="post_info.php" class="flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 p-4 rounded-2xl font-bold text-sm transition shadow-lg shadow-blue-900/20">
                <span>📢</span> Info Baru
            </a>
            <a href="rekap_izin.php" class="flex items-center justify-center gap-2 bg-orange-600 hover:bg-orange-700 p-4 rounded-2xl font-bold text-sm transition shadow-lg shadow-orange-900/20">
                <span>📋</span> Rekap Izin
            </a>
        </section>
        <?php endif; ?>

        <div class="flex justify-between items-center">
            <h2 class="text-sm font-bold text-gray-400 tracking-widest uppercase">Pengumuman Kelas</h2>
        </div>

        <?php if(mysqli_num_rows($announcements) > 0): ?>
            <?php while($info = mysqli_fetch_assoc($announcements)): ?>
                <div class="bg-gray-900 p-5 rounded-2xl border border-gray-800 shadow-xl border-l-4 border-l-blue-500">
                    <h4 class="text-sm font-bold text-blue-400 mb-1"><?= $info['judul']; ?></h4>
                    <p class="text-[10px] text-gray-500 mb-3"><?= date('d M, H:i', strtotime($info['created_at'])); ?></p>
                    <p class="text-sm text-gray-300 leading-relaxed"><?= nl2br($info['isi']); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center py-10">
                <p class="text-gray-600 text-sm italic">Mading masih kosong.</p>
            </div>
        <?php endif; ?>
    </main>

    <!-- Modal Penampil Story -->
    <div id="storyViewer" class="fixed inset-0 z-[100] bg-black hidden flex-col">
        <div class="flex gap-1 p-2 absolute top-0 w-full z-20">
            <div class="h-1 bg-white/30 flex-1 rounded-full overflow-hidden">
                <div id="storyProgress" class="h-full bg-white w-0 transition-all duration-100 ease-linear"></div>
            </div>
        </div>
        <div class="flex justify-between items-center p-4 mt-4 z-20">
            <div class="flex items-center gap-2">
                <span id="storyUserName" class="text-sm font-bold bg-black/50 px-3 py-1 rounded-full">Username</span>
            </div>
            <button onclick="closeStory()" class="text-3xl bg-black/50 w-10 h-10 rounded-full">&times;</button>
        </div>
        <div id="storyMainContent" class="flex-1 flex items-center justify-center"></div>
    </div>

    <!-- Bottom Nav -->
    <div class="fixed bottom-0 left-0 right-0 bg-gray-900/90 backdrop-blur-md border-t border-gray-800 px-8 py-3 flex justify-between items-center z-50">
        <a href="index.php" class="text-blue-500 text-xl">🏠</a>
        <a href="global_chat.php" class="text-gray-500 text-xl">💬</a>
        <a href="schedule.php" class="text-gray-500 text-xl">📅</a>
        <a href="ajukan_izin.php" class="text-gray-500 text-xl">📝</a>
        <a href="profile.php" class="text-gray-500 text-xl">👤</a>
    </div>

    <script>
        let progressInterval;
        function openStory(type, content, user) {
            const viewer = document.getElementById('storyViewer');
            const main = document.getElementById('storyMainContent');
            const name = document.getElementById('storyUserName');
            const progress = document.getElementById('storyProgress');
            viewer.classList.remove('hidden');
            name.innerText = user;
            
            if (type === 'image') {
                main.innerHTML = `<img src="assets/stories/${content}" class="max-w-full max-h-full">`;
            } else if (type === 'video') {
                main.innerHTML = `<video src="assets/stories/${content}" autoplay class="max-w-full max-h-full"></video>`;
            } else {
                main.innerHTML = `<div class="p-10 bg-blue-700 text-center font-bold text-2xl h-full w-full flex items-center justify-center">${content}</div>`;
            }

            let width = 0;
            clearInterval(progressInterval);
            progressInterval = setInterval(() => {
                if (width >= 100) closeStory();
                else { width++; progress.style.width = width + '%'; }
            }, 50);
        }
        function closeStory() {
            document.getElementById('storyViewer').classList.add('hidden');
            clearInterval(progressInterval);
        }
    </script>
</body>
</html>