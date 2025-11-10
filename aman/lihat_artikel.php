<?php
require '../config.php';
require 'auth.php';
require_login(); // Cek login

$article = null;
$message = '';

if (!isset($_GET['id'])) {
    die("ID Artikel tidak ditemukan.");
}

$article_id = $_GET['id'];
$user_id = $_SESSION['user_id_aman']; // Ambil ID user yang sedang login

// AMAN: Query ini memeriksa ID artikel DAN mencocokkannya dengan user_id dari session.
// Ini memastikan user hanya bisa melihat artikel milik mereka sendiri.
$sql = "SELECT * FROM articles_aman WHERE id = ? AND user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$article_id, $user_id]);
$article = $stmt->fetch();

// Jika $article kosong, artinya artikel itu tidak ada ATAU bukan milik user ini.
if (!$article) {
    $message = "Akses Ditolak! Artikel ini tidak ditemukan atau bukan milik Anda.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lihat Artikel (AMAN)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-xl p-8">
        <h1 class="text-3xl font-bold text-green-600 mb-6">Lihat Artikel (AMAN)</h1>
        
        <?php if ($message && !$article): // Hanya tampilkan pesan error jika artikel gagal dimuat ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($article): ?>
            <div class="border-l-4 border-green-500 p-4 bg-green-50 mb-6">
                <h3 class="text-xl font-bold text-green-700">✅ Keamanan Terverifikasi</h3>
                <p class="text-gray-700">Halaman ini hanya menampilkan artikel yang 100% milik Anda.</p>
            </div>

            <h2 class="text-2xl font-bold mb-2"><?php echo $article['title']; ?></h2>
            <p class="text-gray-500 mb-4">Artikel ID: <?php echo $article['id']; ?> | User ID Pemilik: <?php echo $article['user_id']; ?></p>
            <hr class="my-4">
            <div class="prose max-w-none">
                <p><?php echo nl2br($article['content']); ?></p>
            </div>
            
            <?php if ($article['file_path']): ?>
                <div class="mt-6">
                    <p class="font-bold">File Terlampir:</p>
                    <a href="<?php echo $article['file_path']; ?>" target="_blank" class="text-blue-600 hover:underline">
                        <?php echo $article['file_path']; ?>
                    </a>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <a href="admin.php" class="inline-block mt-8 bg-gray-200 text-gray-700 p-2 rounded hover:bg-gray-300">&larr; Kembali ke Admin</a>
    </div>
</body>
</html>