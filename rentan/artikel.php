<?php
require '../config.php';
require 'auth.php';
require_login();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id_rentan'];

    $file_path = null;
    if (!empty($_FILES['file']['name'])) {
        // VULNERABLE: Folder upload ada di root
        $upload_dir = '../uploads_rentan/'; 
        $file_name = $_FILES['file']['name'];
        $tmp_file = $_FILES['file']['tmp_name'];
        // VULNERABLE: Menggunakan nama file asli, bisa menimpa file
        $target = $upload_dir . basename($file_name); 

        if (move_uploaded_file($tmp_file, $target)) {
            $file_path = $target;
        }
    }

    // Menggunakan tabel articles_rentan
    $stmt = $pdo->prepare("INSERT INTO articles_rentan (user_id, title, content, file_path) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $title, $content, $file_path]);

    $message = "Artikel berhasil disimpan!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - Versi RENTAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-red-50 to-yellow-100 p-4">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl p-8 space-y-6">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-800">
                    Tulis Artikel (Versi RENTAN)
                </h2>
                <div class="mt-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg" role="alert">
                    <p class="font-bold">⚠️ PERINGATAN</p>
                    <p>Versi ini memungkinkan upload file PHP berbahaya!</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="bg-yellow-100 border border-yellow-300 text-yellow-800 px-4 py-3 rounded-lg text-center" role="alert">
                    <p><?php echo $message; ?></p>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                    <input id="title" type="text" name="title" required class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg shadow-sm transition duration-300 focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent">
                </div>
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Isi Artikel</label>
                    <textarea id="content" name="content" rows="6" required class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg shadow-sm transition duration-300 focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent"></textarea>
                </div>
                 <div>
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-1">File (opsional)</label>
                    <input id="file" name="file" type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 transition-colors cursor-pointer">
                </div>
                <div class="flex items-center gap-4 pt-2">
                     <a href="dashboard.php" class="w-1/3 text-center bg-gray-200 text-gray-700 font-bold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300 ease-in-out">
                        Kembali
                    </a>
                    <button type="submit" class="w-2/3 bg-gradient-to-r from-red-500 to-yellow-500 text-white font-bold py-3 px-4 rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 ease-in-out">
                        Simpan Artikel
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>