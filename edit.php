<?php
require 'config.php';
redirect_if_not_logged_in();

if (!is_admin()) {
    die("Akses ditolak");
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mhs) {
    die("Data tidak ditemukan");
}

$errors = [];
$nama = $mhs['nama'];
$nim = $mhs['nim'];
$jurusan = $mhs['jurusan'];
$email = $mhs['email'];
$foto_name = $mhs['foto'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $nim_new = trim($_POST['nim']);
    $jurusan = trim($_POST['jurusan']);
    $email = trim($_POST['email']);

    if (!$nama) $errors[] = "Nama wajib diisi";
    if (!$nim_new) $errors[] = "NIM wajib diisi";
    if (!$jurusan) $errors[] = "Jurusan wajib diisi";
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid";

    // Cek NIM unik kecuali data ini
    if ($nim_new !== $nim) {
        $stmt = $pdo->prepare("SELECT id FROM mahasiswa WHERE nim = ? AND id != ?");
        $stmt->execute([$nim_new, $id]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "NIM sudah terdaftar";
        }
    }

    // Upload foto baru jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['foto']['tmp_name'];
        $file_name = $_FILES['foto']['name'];
        $file_size = $_FILES['foto']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($file_ext, $allowed)) {
            $errors[] = "Format foto harus jpg, jpeg, png, atau gif";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $errors[] = "Ukuran foto maksimal 2MB";
        } else {
            $new_foto_name = uniqid() . '.' . $file_ext;
            move_uploaded_file($file_tmp, 'uploads/' . $new_foto_name);
            // hapus foto lama jika ada
            if ($foto_name && file_exists('uploads/' . $foto_name)) {
                unlink('uploads/' . $foto_name);
            }
            $foto_name = $new_foto_name;
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE mahasiswa SET nama = ?, nim = ?, jurusan = ?, email = ?, foto = ? WHERE id = ?");
        $stmt->execute([$nama, $nim_new, $jurusan, $email, $foto_name, $id]);
        header("Location: index.php");
        exit;
    }
}
?>

<h2>Edit Mahasiswa</h2>
<?php foreach($errors as $error): ?>
    <p style="color:red;"><?=htmlspecialchars($error)?></p>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    Nama: <input type="text" name="nama" value="<?=htmlspecialchars($nama)?>"><br>
    NIM: <input type="text" name="nim" value="<?=htmlspecialchars($nim)?>"><br>
    Jurusan: <input type="text" name="jurusan" value="<?=htmlspecialchars($jurusan)?>"><br>
    Email: <input type="email" name="email" value="<?=htmlspecialchars($email)?>"><br>
    Foto saat ini: 
    <?php if ($foto_name && file_exists('uploads/' . $foto_name)): ?>
        <img src="uploads/<?=htmlspecialchars($foto_name)?>" width="50" alt="Foto">
    <?php else: ?>
        -
    <?php endif; ?>
    <br>
    Ganti Foto: <input type="file" name="foto" accept="image/*"><br>
    <button type="submit">Update</button>
</form>
<p><a href="index.php">Kembali</a></p>