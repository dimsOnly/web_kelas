<?php
session_start();
include 'includes/config.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Cerita Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white p-6">
    <div class="max-w-md mx-auto bg-gray-900 p-6 rounded-3xl border border-gray-800">
        <h2 class="text-xl font-bold mb-6 text-center">Buat Cerita Baru</h2>
        
        <!-- Area Preview -->
        <div id="preview-container" class="hidden mb-4 w-full h-64 bg-black rounded-2xl overflow-hidden flex items-center justify-center border border-gray-700">
            <img id="img-preview" class="hidden w-full h-full object-cover">
            <video id="video-preview" class="hidden w-full h-full object-cover" controls></video>
        </div>

        <form action="process_story.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <select name="type" id="type" class="w-full p-3 bg-gray-800 rounded-xl outline-none" onchange="updateUI()">
                <option value="image">Foto</option>
                <option value="video">Video</option>
                <option value="note">Catatan Teks</option>
                <option value="voice">Voice Note</option>
            </select>

            <!-- Input File -->
            <input type="file" name="file_story" id="file_input" class="w-full p-2 bg-gray-800 rounded-xl border border-gray-700" onchange="previewFile()">
            
            <!-- Input Teks -->
            <textarea name="note_text" id="note_input" class="hidden w-full p-3 bg-gray-800 rounded-xl h-24" placeholder="Tulis sesuatu..."></textarea>

            <button name="post_story" class="w-full bg-blue-600 p-4 rounded-2xl font-bold">Posting Sekarang</button>
            <a href="index.php" class="block text-center text-sm text-gray-500 mt-2">Batal</a>
        </form>
    </div>

    <script>
        function updateUI() {
            const type = document.getElementById('type').value;
            const fileInput = document.getElementById('file_input');
            const noteInput = document.getElementById('note_input');
            
            if(type === 'note') {
                fileInput.classList.add('hidden');
                noteInput.classList.remove('hidden');
            } else {
                fileInput.classList.remove('hidden');
                noteInput.classList.add('hidden');
            }
        }

        function previewFile() {
            const file = document.getElementById('file_input').files[0];
            const type = document.getElementById('type').value;
            const previewContainer = document.getElementById('preview-container');
            const imgPrev = document.getElementById('img-preview');
            const vidPrev = document.getElementById('video-preview');

            if (file) {
                previewContainer.classList.remove('hidden');
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (type === 'image') {
                        imgPrev.src = e.target.result;
                        imgPrev.classList.remove('hidden');
                        vidPrev.classList.add('hidden');
                    } else if (type === 'video') {
                        vidPrev.src = e.target.result;
                        vidPrev.classList.remove('hidden');
                        imgPrev.classList.add('hidden');
                    }
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>