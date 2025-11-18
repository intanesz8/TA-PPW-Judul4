<?php
include "session_check.php";
include "koneksi.php"; 

$errors = []; 
$old_input = []; 

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama']);
    $telepon = trim($_POST['telepon']);
    $email = trim($_POST['email']);

    $old_input = ['nama' => $nama, 'telepon' => $telepon, 'email' => $email];

    // Validasi Nama (Tidak boleh kosong)
    if (empty($nama)) {
        $errors[] = "Nama lengkap wajib diisi!";
    }

    // Validasi Telepon (Hanya angka, minimal 10, maksimal 15 digit)
    if (empty($telepon)) {
        $errors[] = "Nomor telepon wajib diisi!";
    } elseif (!preg_match("/^[0-9]{10,15}$/", $telepon)) {
        $errors[] = "Format telepon salah! Harus angka dan terdiri dari 10-15 digit.";
    }

    // Validasi Email (Format email standar)
    if (empty($email)) {
        $errors[] = "Email wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid! (Contoh: user@domain.com)";
    }

    if (empty($errors)) {
        $kontak_baru = [
            "id" => time(),
            "nama" => $nama,
            "telepon" => $telepon,
            "email" => $email
        ];

        $semua_kontak = loadData(); 
        $semua_kontak[] = $kontak_baru; 
        saveData($semua_kontak);

        header("Location: kontak-list.php?success=added");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-pink-50 to-pink-100 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full bg-white p-8 rounded-3xl shadow-2xl border border-pink-100">
        <h2 class="text-3xl font-bold text-center text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-rose-600 mb-6">Tambah Kontak</h2>

        <?php if (!empty($errors)): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl text-sm shadow-sm">
                <p class="font-bold mb-1">Oops! Perbaiki kesalahan berikut:</p>
                <ul class="list-disc list-inside space-y-1">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                <input type="text" name="nama" 
                       value="<?= htmlspecialchars($old_input['nama'] ?? '') ?>"
                       class="w-full px-4 py-3 rounded-xl border border-pink-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition-all"
                       required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nomor Telepon</label>
                <input type="tel" name="telepon" 
                       value="<?= htmlspecialchars($old_input['telepon'] ?? '') ?>"
                       pattern="[0-9]{10,15}"
                       title="Hanya angka, 10-15 digit"
                       class="w-full px-4 py-3 rounded-xl border border-pink-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition-all"
                       placeholder="Contoh: 08123456789"
                       required>
                <p class="text-xs text-gray-400 mt-1 ml-1">*Hanya angka (10-15 digit)</p>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                <input type="email" name="email" 
                       value="<?= htmlspecialchars($old_input['email'] ?? '') ?>"
                       class="w-full px-4 py-3 rounded-xl border border-pink-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition-all"
                       placeholder="nama@email.com"
                       required>
            </div>

            <div class="flex gap-4">
                <a href="dashboard.php" class="w-1/2 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-semibold rounded-xl transition-all text-center border border-gray-200">Batal</a>
                <button type="submit" name="submit" class="w-1/2 py-3 bg-gradient-to-r from-pink-500 to-rose-600 hover:from-pink-600 hover:to-rose-700 text-white font-bold rounded-xl shadow-lg transform hover:scale-105 transition-all">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>