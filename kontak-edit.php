<?php
include "session_check.php";
include "koneksi.php"; 
$data = loadData();
$kontak = null;
$errors = [];

// Cek apakah ada ID di URL
if (isset($_GET['id'])) {
    $id_edit = $_GET['id']; 
    foreach ($data as $d) {
        if ($d['id'] == $id_edit) {
            $kontak = $d;
            break;
        }
    }
    if (!$kontak) {
        header("Location: kontak-list.php?error=notfound");
        exit;
    }
} else {
    header("Location: kontak-list.php?error=no_id_for_edit");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if ($_POST['id_hidden'] != $kontak['id']) { 
        $errors[] = "ID kontak tidak cocok! Terjadi kesalahan saat pengiriman data.";
    }

    if (empty($_POST['nama'])) {
        $errors[] = "Nama wajib diisi!";
    }

    if (empty($_POST['telepon'])) {
        $errors[] = "Nomor telepon wajib diisi!";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $_POST['telepon'])) {
        $errors[] = "Nomor telepon harus 10–15 digit angka!";
    }

    if (empty($_POST['email'])) {
        $errors[] = "Email wajib diisi!";
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid!";
    }

    if (empty($errors)) {
        foreach ($data as &$d) {
            if ($d['id'] == $_POST['id_hidden']) { 
                $d['nama'] = htmlspecialchars($_POST['nama']);
                $d['telepon'] = htmlspecialchars($_POST['telepon']);
                $d['email'] = htmlspecialchars($_POST['email']);
                break;
            }
        }
        saveData($data); 
        header("Location: kontak-list.php?success=edited");
        exit;
    } else {
        $kontak['nama'] = $_POST['nama'];
        $kontak['telepon'] = $_POST['telepon'];
        $kontak['email'] = $_POST['email'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="bg-gradient-to-br from-pink-50 to-pink-100 min-h-screen flex items-center justify-center p-6">

<div class="max-w-md w-full mx-auto bg-white p-8 rounded-3xl shadow-2xl border border-pink-100 transform transition-all duration-300">

    <h2 class="text-3xl font-bold text-center text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-rose-600 mb-8">
        Edit Kontak
    </h2>

    <?php if (!empty($errors)): ?>
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl text-sm shadow-sm">
            <ul class="list-disc list-inside space-y-1">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="id_hidden" value="<?= htmlspecialchars($kontak['id']); ?>">

        <div class="mb-4">
            <label for="nama" class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
            <input type="text" id="nama" name="nama"
                value="<?= htmlspecialchars($kontak['nama'] ?? '') ?>"
                class="w-full px-4 py-3 rounded-xl border border-pink-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition-all" 
                placeholder="Masukkan nama kontak" required>
        </div>

        <div class="mb-4">
            <label for="telepon" class="block text-gray-700 font-semibold mb-2">Nomor Telepon</label>
            <input type="text" id="telepon" name="telepon"
                value="<?= htmlspecialchars($kontak['telepon'] ?? '') ?>"
                class="w-full px-4 py-3 rounded-xl border border-pink-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition-all" 
                placeholder="Contoh: 0812..." required>
        </div>

        <div class="mb-8">
            <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
            <input type="email" id="email" name="email"
                value="<?= htmlspecialchars($kontak['email'] ?? '') ?>"
                class="w-full px-4 py-3 rounded-xl border border-pink-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition-all" 
                placeholder="nama@email.com" required>
        </div>

        <div class="flex gap-4">
            <a href="kontak-list.php" 
               class="w-1/2 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-semibold rounded-xl transition-all text-center shadow-sm border border-gray-200">
               Batal
            </a>
            <button type="submit" 
                    class="w-1/2 py-3 bg-gradient-to-r from-pink-500 to-rose-600 hover:from-pink-600 hover:to-rose-700 text-white font-bold rounded-xl shadow-lg transform hover:scale-[1.02] transition-all">
                Simpan
            </button>
        </div>
    </form>

</div>
</body>
</html>