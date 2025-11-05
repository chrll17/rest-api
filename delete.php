<?php
require 'config.php';
redirect_if_not_logged_in();

if (!is_admin()) {
    die("Akses ditolak");
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT foto FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch(PDO::FETCH_ASSOC);

if ($mhs) {
    // hapus foto jika ada
    if ($mhs['foto'] && file_exists('uploads/' . $mhs['foto'])) {
        unlink('uploads/' . $mhs['foto']);
    }
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;