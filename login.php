<?php
require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $errors[] = "Username dan password wajib diisi";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);

        //buat objek bernama $user,lalu panggil method fetch pada objek $stmt untuk mengisi $user dengan 1 baris data array asosiatif 
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        //Jika user ditemukan di database DAN password yang dimasukkan user cocok dengan hash yang tersimpan, maka anggap login valid
        if ($user && password_verify($password, $user['password'])) {
            // login sukses
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit;
        } else {
            $errors[] = "Username atau password salah";
        }
    }
}
?>

<h2>Login</h2>
<?php foreach($errors as $error): ?>
    <p style="color:red;"><?=htmlspecialchars($error)?></p>
<?php endforeach; ?>
<form method="post">
    Username: <input type="text" name="username" value="<?=htmlspecialchars($_POST['username'] ?? '')?>"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit">Login</button>
</form>
<p>Belum punya akun? <a href="register.php">Register</a></p>