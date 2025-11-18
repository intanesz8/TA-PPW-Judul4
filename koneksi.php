<?php

function loadData() {
    $dir = "database";
    $file = "$dir/kontak.json";

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    if (!file_exists($file)) {
        file_put_contents($file, "[]");
    }

    $data = file_get_contents($file);

    if (!$data) {
        file_put_contents($file, "[]");
        $data = "[]";
    }

    return json_decode($data, true);
}

function saveData($data) {
    $dir = "database";
    $file = "$dir/kontak.json";

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}
?>
