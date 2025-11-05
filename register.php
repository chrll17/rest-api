<?php
require 'config.php';//memanggil file config, biasanya berisi koneksi database $pdo dan function helper (is_logged_in(), dll).

$errors = [];//siapkan array kosong untuk menampung pesan error validasi (misalnya username kosong, password tidak sama, dll).

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $role = 'user'; // default role

    if (empty($username)) {
        $errors[] = "Username wajib diisi";
    }
    if (empty($password)) {
        $errors[] = "Password wajib diisi";
    }
    if ($password !== $password_confirm) {
        $errors[] = "Password dan konfirmasi password tidak sama";
    }

    if (empty($errors)) {
        // cek username sudah ada atau belum
        //buat objek bernama $stmt_cek, lalu berikan isi query SQL: 'Ambil (SELECT) kolom id dari tabel users di mana kolom username sama dengan nilai yang akan diberikan nanti (placeholder ?).
        $stmt_cek = $pdo->prepare("SELECT id FROM users WHERE username = ?"); 

        //Panggil method execute() pada objek $stmt_cek yang sudah disiapkan.Berikan parameter berupa array [$username] untuk mengisi placeholder ? dengan nilai variabel $username
        $stmt_cek->execute([$username]);

        //Panggil method rowCount() pada objek $stmt_cek untuk menghitung berapa baris data yang diambil dari database.Jika lebih dari 0, berarti username sudah ada
        if ($stmt_cek->rowCount() > 0) {
            $errors[] = "Username sudah digunakan";

        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            //buat objek $stmt_cek,lalu berikan query SQL untuk menyisipkan (INSERT) data ke tabel users: kolom username, password, dan role akan diisi dengan nilai yang akan diberikan nanti (3 placeholder ?).
            $stmt_insert = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");

            //Panggil method execute() pada objek $stmt yang sudah disiapkan.Berikan parameter berupa array [$username, $hash, $role] untuk mengisi 3 placeholder ? secara berurutan.
            $stmt_insert->execute([$username, $hash, $role]);
            
            if($stmt_insert->rowCount() > 0){
                
                header("Location: login.php");
                exit;
            }else{
                $errors[]="data tidak tersimpan,coba lagi";
            }
        }
    }
}
?>

<h2>Register</h2>
<?php foreach($errors as $error): ?>
    <p style="color:red;"><?=htmlspecialchars($error)?></p>
<?php endforeach; ?>
<form method="post">
    Username: <input type="text" name="username" value="<?=htmlspecialchars($_POST['username'] ?? '')?>"><br>
    Password: <input type="password" name="password"><br>
    Konfirmasi Password: <input type="password" name="password_confirm"><br>
    <button type="submit">Register</button>
</form>
<p>Sudah punya akun? <a href="login.php">Login</a></p>