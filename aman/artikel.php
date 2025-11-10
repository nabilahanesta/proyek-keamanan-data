<?php
require '../config.php';
require 'auth.php';
require_login();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id_aman'];

    $file_path = null;
    if (!empty($_FILES['file']['name'])) {
        // AMAN: Direktori upload
        $upload_dir = '../uploads_aman/'; 
        $file_name = $_FILES['file']['name'];
        $tmp_file = $_FILES['file']['tmp_name'];
        $file_size = $_FILES['file']['size'];

        // AMAN: Cek ekstensi
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext)) {
            die("Ekstensi file tidak diizinkan!");
        }

        // AMAN: Cek ukuran
        if ($file_size > 2 * 1024 * 1024) { // 2MB
            die("File terlalu besar! Maksimal 2MB.");
        }

        // AMAN: Cek MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmp_file);
        finfo_close($finfo);

        $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        if (!in_array($mime, $allowed_mimes)) {
            die("Tipe file tidak valid!");
        }

        // AMAN: Buat nama unik untuk file
        $new_name = uniqid('upload_') . '.' . $ext;
        $target = $upload_dir . $new_name;

        if (move_uploaded_file($tmp_file, $target)) {
            $file_path = $target;
        } else {
            die("Gagal menyimpan file.");
        }
    }

    // AMAN: Prepared statements dan tabel articles_aman
    $stmt = $pdo->prepare("INSERT INTO articles_aman (user_id, title, content, file_path) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $title, $content, $file_path]);

    $message = "Artikel berhasil disimpan dengan aman!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - Versi AMAN</title>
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

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-green-100 p-4">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl p-8 space-y-6">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-800">
                    Tulis Artikel (Versi AMAN)
                </h2>
                <div class="mt-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r-lg" role="alert">
                    <p class="font-bold">✅ Versi Aman</p>
                    <p>File berbahaya diblokir, hanya gambar & PDF yang diizinkan.</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg text-center" role="alert">
                    <p><?php echo $message; ?></p>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                    <input id="title" type="text" name="title" required class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg shadow-sm transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                </div>
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Isi Artikel</label>
                    <textarea id="content" name="content" rows="6" required class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg shadow-sm transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"></textarea>
                </div>
                 <div>
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-1">File (opsional)</label>
                    <input id="file" name="file" type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 transition-colors cursor-pointer">
                </div>
                <div class="flex items-center gap-4 pt-2">
                    <a href="dashboard.php" class="w-1/3 text-center bg-gray-200 text-gray-700 font-bold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300 ease-in-out">
                        Kembali
                    </a>
                    <button type="submit" class="w-2/3 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-bold py-3 px-4 rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 ease-in-out">
                        Simpan Artikel
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>