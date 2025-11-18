<?php
include "session_check.php";
include "koneksi.php"; 

// Ambil semua data dari JSON
$all_data = loadData(); 

// Cek apakah user melakukan pencarian
$keyword = isset($_GET['cari']) ? trim($_GET['cari']) : '';

// Logika Filtering Data
if ($keyword) {
    $data = array_filter($all_data, function($item) use ($keyword) {
        return (stripos($item['nama'], $keyword) !== false) || 
               (stripos($item['telepon'], $keyword) !== false) ||
               (stripos($item['email'], $keyword) !== false);
    });
} else {
    $data = $all_data;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .table-auto th, .table-auto td { border-color: #fbcfe8; }
    </style>
</head>
<body class="bg-gradient-to-br from-pink-50 to-pink-100 min-h-screen flex items-center justify-center p-6">

<div class="max-w-5xl w-full mx-auto bg-white p-8 md:p-10 rounded-3xl shadow-2xl border border-pink-100 transform transition-all duration-300">

    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <h2 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-rose-600">
            Daftar Kontak
        </h2>
        
        <form action="kontak-list.php" method="GET" class="w-full md:w-auto relative group">
            <input type="text" name="cari" value="<?= htmlspecialchars($keyword); ?>" 
                   placeholder="Cari data..." 
                   class="w-full md:w-64 pl-5 pr-12 py-2.5 rounded-xl border border-pink-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition-all bg-white text-gray-700 shadow-sm">
            <button type="submit" class="absolute right-3 top-2.5 text-pink-400 group-focus-within:text-pink-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>
    </div>

    <?php if($keyword): ?>
        <div class="mb-6 flex items-center justify-center bg-pink-50 p-3 rounded-xl border border-pink-100">
            <span class="text-gray-600 mr-2">Hasil pencarian: </span>
            <span class="font-bold text-pink-600">"<?= htmlspecialchars($keyword); ?>"</span>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl shadow-sm text-center flex items-center justify-center gap-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-semibold">
            <?php 
                if($_GET['success'] == 'added') echo "Kontak berhasil ditambahkan!";
                elseif($_GET['success'] == 'edited') echo "Kontak berhasil diperbarui!";
                elseif($_GET['success'] == 'deleted') echo "Kontak berhasil dihapus!";
            ?>
            </span>
        </div>
    <?php endif; ?>

    <?php if (empty($data)): ?>
        <div class="mb-6 py-12 bg-pink-50/50 border border-dashed border-pink-300 text-pink-700 rounded-xl text-center">
            <?php if($keyword): ?>
                <p class="text-lg font-semibold text-gray-600">Tidak ditemukan data.</p>
                <a href="kontak-list.php" class="mt-4 inline-block px-6 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-xl font-bold shadow-md transition-all">
                    Reset Pencarian
                </a>
            <?php else: ?>
                <p class="text-lg text-gray-600 mb-4">Belum ada kontak tersimpan.</p>
                <a href="kontak-tambah.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-pink-500 to-rose-600 hover:from-pink-600 hover:to-rose-700 text-white rounded-xl font-bold shadow-lg transform hover:scale-105 transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Kontak Baru
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto mb-8 shadow-lg rounded-2xl border border-pink-100">
            <table class="w-full table-auto text-left text-gray-700">
                <thead class="bg-gradient-to-r from-pink-500 to-rose-600 text-white">
                    <tr>
                        <th class="p-5 font-bold text-sm uppercase tracking-wider text-center w-16 rounded-tl-xl">No</th>
                        
                        <th class="p-5 font-bold text-sm uppercase tracking-wider">Nama</th>
                        <th class="p-5 font-bold text-sm uppercase tracking-wider">Telepon</th>
                        <th class="p-5 font-bold text-sm uppercase tracking-wider">Email</th>
                        <th class="p-5 font-bold text-sm uppercase tracking-wider text-center rounded-tr-xl"></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-pink-100">
                    <?php 
                        $no = 1; 
                        foreach ($data as $d): 
                    ?>
                    <tr class="hover:bg-pink-50/80 transition-colors duration-150">
                        
                        <td class="p-5 font-semibold text-gray-500 text-center">
                            <?= $no++; ?>
                        </td>

                        <td class="p-5 font-semibold text-gray-800"><?= htmlspecialchars($d['nama']); ?></td>
                        <td class="p-5 font-medium text-gray-600"><?= htmlspecialchars($d['telepon']); ?></td>
                        <td class="p-5 text-gray-600"><?= htmlspecialchars($d['email']); ?></td>
                        <td class="p-5 text-center flex justify-center space-x-3">
                            <a href="kontak-edit.php?id=<?= urlencode($d['id']); ?>" 
                               class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white transition-all shadow-sm" 
                               title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </a>
                            <a href="kontak-hapus.php?id=<?= urlencode($d['id']); ?>" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus kontak ini?')" 
                               class="w-10 h-10 flex items-center justify-center rounded-full bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition-all shadow-sm" 
                               title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 
                                01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1H9a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="mt-6 text-center">
        <a href="dashboard.php" class="inline-flex items-center text-gray-500 hover:text-pink-600 font-semibold transition-colors duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>