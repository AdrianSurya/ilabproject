<?php
$conn = new mysqli("localhost", "root", "", "jadwal_lab");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Tambah Guru
if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  $foto = "";

  if (!empty($_FILES['foto']['name'])) {
    $foto = "img/guru/" . basename($_FILES['foto']['name']);
    move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
  }

  $conn->query("INSERT INTO guru (nama, foto) VALUES ('$nama', '$foto')");
  header("Location: crud_guru.php");
  exit;
}

// Hapus Guru
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  $conn->query("DELETE FROM guru WHERE id=$id");
  header("Location: crud_guru.php");
  exit;
}

// Update Guru
if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $nama = $_POST['nama'];

  $foto = $_POST['foto_lama'];
  if (!empty($_FILES['foto']['name'])) {
    $foto = "img/guru/" . basename($_FILES['foto']['name']);
    move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
  }

  $conn->query("UPDATE guru SET nama='$nama', foto='$foto' WHERE id=$id");
  header("Location: crud_guru.php");
  exit;
}

$guru = $conn->query("SELECT * FROM guru ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CRUD Guru</title>
  <style>
    body { font-family: Arial; background: #f8f9fa; padding: 20px; }
    h1 { text-align: center; color: teal; }
    form { background: white; padding: 20px; border-radius: 10px; width: 400px; margin: auto; box-shadow: 0 0 10px #ccc; }
    input, select { width: 100%; padding: 8px; margin: 5px 0 10px; border: 1px solid #ccc; border-radius: 5px; }
    button { background: teal; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #007b7b; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background: teal; color: white; }
    img { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; }

    .crud-nav {
  display: flex;
  justify-content: center;
  gap: 15px;
  margin-bottom: 20px;
  padding: 10px;
  background: rgba(0, 128, 128, 0.8);
  border-radius: 10px;
}

.crud-nav a {
  text-decoration: none;
  color: white;
  background: teal;
  padding: 8px 16px;
  border-radius: 8px;
  font-weight: bold;
  transition: all 0.2s ease;
}

.crud-nav a:hover {
  background: white;
  color: teal;
  transform: scale(1.05);
}

  </style>
</head>
<body>
<div class="crud-nav">
  <a href="crud_jadwal.php">Jadwal</a>
  <a href="crud_guru.php"> Guru</a>
  <a href="crud_pemakaian.php"> Pemakaian</a>
</div>

<h1>Manajemen Data Guru</h1>

<form method="post" enctype="multipart/form-data">
  <h3>Tambah Guru</h3>
  <input type="text" name="nama" placeholder="Nama Guru" required>
  <input type="file" name="foto" accept="image/*">
  <button type="submit" name="tambah">Tambah</button>
</form>

<table>
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Foto</th>
    <th>Aksi</th>
  </tr>
  <?php while ($row = $guru->fetch_assoc()) { ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td><img src="<?= $row['foto'] ?>" alt=""></td>
    <td>
      <form method="post" enctype="multipart/form-data" style="display:inline-block">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="text" name="nama" value="<?= $row['nama'] ?>" required>
        <input type="file" name="foto" accept="image/*">
        <input type="hidden" name="foto_lama" value="<?= $row['foto'] ?>">
        <button type="submit" name="update">Simpan</button>
        <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus guru ini?')" style="color:red;">🗑️ Hapus</a>

      </form>
    </td>
  </tr>
  <?php } ?>
</table>

</body>
</html>
