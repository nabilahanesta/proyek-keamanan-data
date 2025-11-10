<?php
require '../config.php';
require 'auth.php';
require_login(); // Pastikan hanya admin (atau user ter-login) yang bisa akses

// Ambil data user rentan
$users_stmt = $pdo->query("SELECT id, username, password_plain FROM users_rentan");
$users = $users_stmt->fetchAll();

// Ambil data artikel rentan
$articles_stmt = $pdo->query("SELECT id, title, file_path FROM articles_rentan");
$articles = $articles_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin (RENTAN)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <h1 class="text-3xl font-bold text-red-600 mb-6">Halaman Admin (RENTAN)</h1>
    <a href="dashboard.php" class="text-blue-500 mb-6 inline-block">&larr; Kembali ke Dashboard</a>

    <div class="bg-white shadow-md rounded p-6 mb-8">
        <h2 class="text-2xl font-semibold mb-4 text-red-700">⚠️ Tabel User (Password Terlihat Jelas)</h2>
        <table class="w-full">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 text-left">ID</th>
                    <th class="p-2 text-left">Username</th>
                    <th class="p-2 text-left">Password (Plain Text)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td class="p-2 border-b"><?php echo $user['id']; ?></td>
                    <td class="p-2 border-b"><?php echo $user['username']; ?></td>
                    <td class="p-2 border-b font-mono text-red-500 font-bold"><?php echo $user['password_plain']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="bg-white shadow-md rounded p-6">
        <h2 class="text-2xl font-semibold mb-4 text-red-700">⚠️ Tabel Artikel (File Upload Berbahaya)</h2>
        <table class="w-full">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 text-left">ID</th>
                    <th class="p-2 text-left">Judul</th>
                    <th class="p-2 text-left">Path File (Coba Klik!)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                <tr>
                    <td class="p-2 border-b"><?php echo $article['id']; ?></td>
                    <td class="p-2 border-b"><?php echo $article['title']; ?></td>
                    <td class="p-2 border-b font-mono">
                        <a href="<?php echo $article['file_path']; ?>" target="_blank" class="text-blue-600 hover:underline">
                            <?php echo $article['file_path']; ?>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>