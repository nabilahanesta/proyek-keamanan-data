<?php
require '../config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // AMAN: Menggunakan password_hash()
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // AMAN: Menggunakan Prepared Statements (anti-SQL Injection)
        $sql = "INSERT INTO users_aman (username, password_hash) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $hashed_password]);
        $message = "Registrasi aman berhasil! Silakan login.";
    } catch (PDOException $e) {
        $message = "Username sudah ada atau error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register (AMAN)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold text-center text-green-600">Register (AMAN)</h2>
        <?php if ($message): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mt-4"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="post" class="mt-6">
            <label class="block mb-2">Username:</label>
            <input type="text" name="username" required class="w-full p-2 border rounded">
            <label class="block mt-4 mb-2">Password:</label>
            <input type="password" name="password" required class="w-full p-2 border rounded">
            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded mt-6 hover:bg-green-700">Register</button>
            <p class="text-center mt-4">Sudah punya akun? <a href="login.php" class="text-blue-500">Login</a></p>
        </form>
    </div>
</body>
</html>