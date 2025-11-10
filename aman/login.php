<?php
session_start(); // WAJIB ada di paling atas
require '../config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // AMAN: Menggunakan Prepared Statements
    $sql = "SELECT * FROM users_aman WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // AMAN: Verifikasi hash dengan password_verify()
    if ($user && password_verify($password, $user['password_hash'])) {
        
        // Simpan SEMUA data yang perlu ke session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username']; // Nama konsisten
        $_SESSION['role'] = $user['role'];       // Sekarang $user['role'] ADA
        
        header('Location: dashboard.php');
        exit();
    } else {
        $message = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login (AMAN)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold text-center text-green-600">Login (AMAN)</h2>
        <p class="text-center text-gray-600">SQL Injection (<strong>' OR '1'='1</strong>) tidak akan berfungsi di sini.</p>
        
        <?php if ($message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mt-4"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="post" class="mt-6">
            <label class="block mb-2">Username:</label>
            <input type="text" name="username" class="w-full p-2 border rounded">
            <label class="block mt-4 mb-2">Password:</label>
            <input type="password" name="password" class="w-full p-2 border rounded">
            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded mt-6 hover:bg-green-700">Login</button>
            <p class="text-center mt-4">Belum punya akun? <a href="register.php" class="text-blue-500">Register</a></p>
        </form>
    </div>
</body>
</html>