<?php
require 'config.php';
redirect_if_not_logged_in();

if (!is_admin()) {
    die("Akses ditolak");
}

$errors = [];
$nama = $nim = $jurusan = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $jurusan = trim($_POST['jurusan']);
    $email = trim($_POST['email']);

    // Validasi
    if (!$nama) $errors[] = "Nama wajib diisi";
    if (!is_numeric($nim)) $errors[] = "NIM wajib diisi";
    if (!$jurusan) $errors[] = "Jurusan wajib diisi";

    // jika email tidak ada ATAU email tidak valid
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid";

    // Cek NIM unik
    $stmt = $pdo->prepare("SELECT id FROM mahasiswa WHERE nim = ?");
    $stmt->execute([$nim]);
    if ($stmt->rowCount() > 0) {
        $errors[] = "NIM sudah terdaftar";
    }

    // Upload foto
    $foto_name = null;

    // Jika field 'foto' ada di superglobal $_FILES DAN error code dari file foto sama dengan UPLOAD_ERR_OK (yaitu 0, artinya sukses upload)
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['foto']['tmp_name'];
        $file_name = $_FILES['foto']['name'];
        $file_size = $_FILES['foto']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        // Jika ekstensi file TIDAK ADA di array $allowed maka error
        if (!in_array($file_ext, $allowed)) {
            $errors[] = "Format foto harus jpg, jpeg, png, atau gif";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $errors[] = "Ukuran foto maksimal 2MB";

            // jika tidak ada error buat nama file unik dengan uniqid ditambah titik dan ekstensi, lalu pindahkan file dari path sementara ke folder 'uploads' dengan nama baru.
        } else {
            $foto_name = uniqid() . '.' . $file_ext;
            move_uploaded_file($file_tmp, 'uploads/' . $foto_name);
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO mahasiswa (nama, nim, jurusan, email, foto) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nama, $nim, $jurusan, $email, $foto_name]);
        header("Location: index.php");
        exit;
    }
}
?>

<h2>Tambah Mahasiswa</h2>
<?php foreach($errors as $error): ?>
    <p style="color:red;"><?=htmlspecialchars($error)?></p>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    Nama: <input type="text" name="nama" value="<?=htmlspecialchars($nama)?>"><br>
    NIM: <input type="text" name="nim" value="<?=htmlspecialchars($nim)?>"><br>
    Jurusan: <input type="text" name="jurusan" value="<?=htmlspecialchars($jurusan)?>"><br>
    Email: <input type="email" name="email" value="<?=htmlspecialchars($email)?>"><br>
    Foto: <input type="file" name="foto" accept="image/*"><br>
    <button type="submit">Simpan</button>
</form>
<p><a href="index.php">Kembali</a></p>