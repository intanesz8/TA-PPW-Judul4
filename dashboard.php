<?php include "session_check.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-pink-50 to-pink-100 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-xl w-full mx-auto bg-white p-10 md:p-12 rounded-3xl shadow-2xl border border-pink-100 transform transition-all duration-300 hover:scale-[1.01]">

        <h2 class="text-5xl md:text-6xl font-extrabold text-center text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-rose-600 mb-4">
            Selamat Datang!
        </h2>

        <p class="text-xl md:text-2xl text-gray-700 mb-8 text-center">
            Halo, <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-rose-700"><?= $_SESSION['username']; ?></span>!
        </p>

        <div class="mb-10">
            <form action="kontak-list.php" method="GET" class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-6 h-6 text-pink-400 group-focus-within:text-pink-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" name="cari" 
                       placeholder="Cari kontak (Nama / Email / No HP)..." 
                       class="w-full pl-12 pr-4 py-4 rounded-2xl border-2 border-pink-100 bg-pink-50/30 text-gray-700 placeholder-pink-300 focus:outline-none focus:border-pink-400 focus:ring-4 focus:ring-pink-100 transition-all duration-300 text-lg shadow-sm hover:shadow-md"
                       autocomplete="off">
            </form>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <a href="kontak-tambah.php"
               class="flex flex-col items-center justify-center px-4 py-4 rounded-xl text-white font-semibold shadow-xl
                      bg-gradient-to-br from-pink-500 to-pink-600
                      hover:from-pink-600 hover:to-pink-700 transform hover:scale-105 transition-all duration-300">
                <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah</span>
            </a>

            <a href="kontak-list.php"
               class="flex flex-col items-center justify-center px-4 py-4 rounded-xl text-white font-semibold shadow-xl
                      bg-gradient-to-br from-rose-500 to-pink-600
                      hover:from-pink-600 hover:to-rose-700 transform hover:scale-105 transition-all duration-300">
                <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span>Daftar</span>
            </a>

            <a href="logout.php"
               class="flex flex-col items-center justify-center px-4 py-4 rounded-xl text-white font-semibold shadow-xl
                      bg-gradient-to-br from-red-500 to-rose-600
                      hover:from-rose-600 hover:to-red-700 transform hover:scale-105 transition-all duration-300">
                <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span>Logout</span>
            </a>
        </div>
    </div>
</body>
</html>