<?php
require 'config.php';
redirect_if_not_logged_in();

//Ambil semua kolom dari tabel mahasiswa, dengan kondisi WHERE 1 (selalu true, setiap baris memenuhi kondisi)
$sql = "SELECT * FROM mahasiswa WHERE 1";

//Ambil nilai parameter 'search' dari URL. Jika tidak ada, set ke string kosong.
$search = $_GET['search'] ?? '';

$params = [];
if ($search) {

    //ambil semua kolom dari tabel mahasiswa dan cari data yang kolom nama mengandung kata kunci atau kolom nim mengandung kata kunci atau kolom jurusan mengandung kata kunci
    $sql .= " AND (nama LIKE ? OR nim LIKE ? OR jurusan LIKE ?)";

    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

//Ambil nilai parameter page dari URL,Jika page tidak ada di URL, gunakan nilai default 1, Konversi nilai tersebut menjadi integer dengan (int) untuk memastikan tipe data angka.Gunakan fungsi max(1, ...) untuk memastikan nilai halaman minimal adalah 1 (tidak boleh kurang dari 1)
$page = max(1, (int)($_GET['page'] ?? 1));

//Menentukan jumlah data yang ingin ditampilkan per halaman
$limit = 5;

//Menghitung posisi data pertama yang akan diambil dari database untuk halaman saat ini.
$offset = ($page - 1) * $limit;

//query untuk hitung jumlah data
$total_stmt = $pdo->prepare($sql);
$total_stmt->execute($params);
$total = $total_stmt->rowCount();

//menghitung jumlah halaman
$total_pages = ceil($total / $limit);

//ambil semua kolom dari tabel mahasiswa dan urutkan hasil query berdasarkan kolom created_at secara menurun (data terbaru muncul paling atas) ambil jumlah data sebanyak nilai $limit dimulai dari data ke $offset
$sql .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$mahasiswas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>




<h2>Daftar Mahasiswa</h2>
<p>Halo, <?=htmlspecialchars($_SESSION['username'])?> (<?=htmlspecialchars($_SESSION['role'])?>) | <a href="logout.php">Logout</a></p>

<form method="get">
    <input type="text" name="search" placeholder="Cari nama, NIM, jurusan" value="<?=htmlspecialchars($search)?>">
    <button type="submit">Cari</button>
</form>

<?php if (is_admin()): ?>
    <p><a href="create.php">Tambah Mahasiswa</a></p>
<?php endif; ?>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Foto</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
        <th>Email</th>
        <?php if (is_admin()): ?>
        <th>Aksi</th>
        <?php endif; ?>
    </tr>
    <?php foreach($mahasiswas as $mhs): ?>
    <tr>
        <td>
            <?php if ($mhs['foto'] && file_exists('uploads/' . $mhs['foto'])): ?>
                <img src="uploads/<?=htmlspecialchars($mhs['foto'])?>" width="50" alt="Foto">
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
        <td><?=htmlspecialchars($mhs['nama'])?></td>
        <td><?=htmlspecialchars($mhs['nim'])?></td>
        <td><?=htmlspecialchars($mhs['jurusan'])?></td>
        <td><?=htmlspecialchars($mhs['email'])?></td>
        <?php if (is_admin()): ?>
        <td>
            <a href="edit.php?id=<?=$mhs['id']?>">Edit</a> |
            <a href="delete.php?id=<?=$mhs['id']?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>

<p>Halaman:
<?php for ($i=1; $i <= $total_pages; $i++): ?>
    <?php if ($i == $page): ?>
        <strong><?=$i?></strong>
    <?php else: ?>
        <a href="?page=<?=$i?>&search=<?=urlencode($search)?>"><?=$i?></a>
    <?php endif; ?>
<?php endfor; ?>
</p>