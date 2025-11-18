<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$timeoutMessage = "";

if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
    $timeoutMessage = "Sesi Anda telah berakhir karena tidak ada aktivitas selama 30 menit. Mohon login kembali.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === "Intan" && $pass === "12345") {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user;
        $_SESSION['last_activity'] = time(); 
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah! Silakan coba lagi.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

    </style>
</head>
<body class="bg-gradient-to-br from-pink-50 to-pink-100 min-h-screen flex items-center justify-center p-6">

<div class="max-w-md w-full mx-auto bg-white p-8 md:p-10 rounded-3xl shadow-2xl border border-pink-100 transform transition-all duration-300">
    <h2 class="text-4xl md:text-5xl font-extrabold text-center text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-rose-600 mb-8">
        Login 
    </h2>

    <?php if($timeoutMessage): ?>
    <div class="mb-6 p-5 bg-yellow-50 border border-yellow-200 text-yellow-700 rounded-xl shadow-sm">
        <p class="text-center"><?= htmlspecialchars($timeoutMessage); ?></p>
    </div>
    <?php endif; ?>

    <?php if($error): ?>
    <div class="mb-6 p-5 bg-red-50 border border-red-200 text-red-700 rounded-xl shadow-sm">
        <p class="text-center font-semibold"><?= htmlspecialchars($error); ?></p>
    </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
        <div>
            <label for="username" class="block text-lg font-semibold text-gray-700 mb-2">Username</label>
            <input type="text" id="username" name="username" required autocomplete="username"
                class="w-full p-3 border border-pink-300 rounded-xl focus:ring-4 focus:ring-pink-200 focus:border-pink-500 transition duration-200 text-lg" placeholder="Masukkan username">
        </div>

        <div>
            <label for="password" class="block text-lg font-semibold text-gray-700 mb-2">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password"
                class="w-full p-3 border border-pink-300 rounded-xl focus:ring-4 focus:ring-pink-200 focus:border-pink-500 transition duration-200 text-lg" placeholder="Masukkan password">
        </div>

        <button type="submit" class="w-full flex items-center justify-center px-6 py-3 rounded-xl text-white font-semibold text-xl shadow-xl
                      bg-gradient-to-br from-pink-500 to-rose-600
                      hover:from-rose-600 hover:to-pink-700 transform hover:scale-105 transition-all duration-300
                      focus:outline-none focus:ring-4 focus:ring-pink-300">
            <svg class="w-7 h-7 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
            Login
        </button>
    </form>
</div>
</body>
</html>