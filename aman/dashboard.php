<?php
require '../config.php';
require 'auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard (AMAN)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen flex flex-col items-center justify-center">
    <div class="bg-white shadow-2xl rounded-2xl p-10 w-full max-w-lg">
        <h1 class="text-3xl font-bold text-green-600 text-center mb-6">Dashboard (AMAN)</h1>
        <p class="text-center mb-8 text-gray-700">
            Selamat datang, <span class="font-semibold text-black">
                <?php echo htmlspecialchars($_SESSION['username_aman']); ?>
            </span>!
        </p>

        <div class="grid grid-cols-1 gap-4">
            <a href="artikel.php" class="bg-green-500 text-white py-3 px-6 rounded-xl text-center hover:bg-green-700 transition duration-200">
                ✍️ Tulis Artikel (Aman)
            </a>
            <a href="admin.php" class="bg-blue-500 text-white py-3 px-6 rounded-xl text-center hover:bg-blue-700 transition duration-200">
                🧑‍💻 Lihat Halaman Admin
            </a>
            <a href="logout.php" class="bg-gray-500 text-white py-3 px-6 rounded-xl text-center hover:bg-gray-700 transition duration-200">
                🚪 Logout
            </a>
        </div>
    </div>
</body>
</html>
