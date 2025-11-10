<?php
require '../config.php';
require 'auth.php'; // Ini berisi require_login()

// 1. CEK APAKAH SUDAH LOGIN
require_login(); 

// 2. CEK APAKAH DIA ADMIN
// (Gunakan nama session yang konsisten: 'username' dan 'role')
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    
    // Tampilkan halaman "Akses Ditolak"
    echo '<!DOCTYPE html>
          <html lang="en">
          <head>
              <meta charset="UTF-8">
              <title>Akses Ditolak</title>
              <script src="https://cdn.tailwindcss.com"></script>
          </head>
          <body class="bg-gray-100 flex items-center justify-center h-screen">
              <div class="bg-white p-8 rounded-lg shadow-md text-center max-w-md">
                  <h1 class="text-4xl font-bold text-red-600 mb-4">AKSES DITOLAK!</h1>
                  <p class="text-lg text-gray-700 mb-6">
                      Anda terdeteksi sebagai <strong>' . htmlspecialchars($_SESSION['username']) . '</strong> (User Biasa).
                      <br>
                      Halaman ini hanya untuk Admin.
                  </p>
                  <p class="text-gray-500">Anda akan dialihkan kembali ke Dashboard dalam 5 detik...</p>
              </div>
          </body>
          </html>';

    // Redirect setelah 5 detik
    header("refresh:5;url=dashboard.php");
    exit(); 
}

// =================================================================
// HANYA ADMIN YANG BISA LEWAT DARI TITIK INI
// =================================================================

// ... (Sisa kode admin.php kamu untuk query tabel user dan artikel) ...
$users_stmt = $pdo->query("SELECT id, username, password_hash FROM users_aman");
// ... dst ...
?>
<!DOCTYPE html>