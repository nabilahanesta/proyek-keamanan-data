<?php
require '../config.php';
require 'auth.php';
require_login(); // Hanya cek login, tidak cek kepemilikan

$article = null;
$message = '';

if (!isset($_GET['id'])) {
    die("ID Artikel tidak ditemukan.");
}

$article_id = $_GET['id'];

// VULNERABLE: Query ini mengambil artikel berdasarkan ID SAJA.
// Ia tidak memeriksa apakah artikel ini milik user yang sedang login.
$sql = "SELECT * FROM articles_rentan WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$article_id]);
$article = $stmt->fetch();

if (!$article) {
    $message = "Artikel tidak ditemukan!";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lihat Artikel (RENTAN)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-xl p-8">
        <h1 class="text-3xl font-bold text-red-600 mb-6">Lihat Artikel (RENTAN)</h1>
        
        <?php if ($message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($article): ?>
            <div class="border-l-4 border-red-500 p-4 bg-red-50 mb-6">
                <h3 class="text-xl font-bold text-red-700">⚠️ Peringatan Keamanan (IDOR)</h3>
                <p class="text-gray-700">Anda bisa melihat artikel ini meskipun bukan milik Anda, hanya dengan tahu ID-nya.</p>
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