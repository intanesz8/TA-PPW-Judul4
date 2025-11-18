<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include "koneksi.php";
$data = loadData();

$id = $_POST['id'];

foreach ($data as &$d) {
    if ($d['id'] == $id) {
        $d['nama'] = $_POST['nama'];
        $d['telepon'] = $_POST['telepon'];
        $d['email'] = $_POST['email'];
        break;
    }
}

saveData($data);

header("Location: kontak-list.php");
exit;
