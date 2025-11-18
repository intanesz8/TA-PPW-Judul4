<?php
include "session_check.php";
include "koneksi.php";

$data = loadData();
$id = $_GET['id'];

$data = array_filter($data, function($c) use ($id) {
    return $c['id'] != $id;
});

saveData($data);
header("Location: kontak-list.php");
exit;
