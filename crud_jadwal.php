<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "jadwal_lab");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Filter hari
$filterHari = $_GET['hari'] ?? 'Semua';

// Tambah Data
if (isset($_POST['tambah'])) {
  $hari = $_POST['hari'];
  $mapel = $_POST['mapel'];
  $jam_mulai = $_POST['jam_mulai'];
  $jam_selesai = $_POST['jam_selesai'];
  $guru_id = $_POST['guru_id'];

  $sql = "INSERT INTO jadwal (hari, mapel, jam_mulai, jam_selesai, guru_id)
          VALUES ('$hari', '$mapel', '$jam_mulai', '$jam_selesai', '$guru_id')";
  $conn->query($sql);
  header("Location: crud_jadwal.php?hari=$hari");
  exit;
}

// Hapus Data
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  $conn->query("DELETE FROM jadwal WHERE id=$id");
  header("Location: crud_jadwal.php");
  exit;
}

// Update Data
if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $hari = $_POST['hari'];
  $mapel = $_POST['mapel'];
  $jam_mulai = $_POST['jam_mulai'];
  $jam_selesai = $_POST['jam_selesai'];
  $guru_id = $_POST['guru_id'];

  $conn->query("UPDATE jadwal SET 
                hari='$hari', mapel='$mapel', jam_mulai='$jam_mulai',
                jam_selesai='$jam_selesai', guru_id='$guru_id'
                WHERE id=$id");
  header("Location: crud_jadwal.php?hari=$hari");
  exit;
}

// Ambil semua guru
$guruList = $conn->query("SELECT * FROM guru ORDER BY nama ASC");

// Ambil jadwal (filter jika dipilih hari tertentu)
$sql = "SELECT jadwal.*, guru.nama, guru.foto
        FROM jadwal 
        LEFT JOIN guru ON jadwal.guru_id = guru.id";
if ($filterHari !== "Semua") {
  $sql .= " WHERE jadwal.hari='$filterHari'";
}
$sql .= " ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'),
          jam_mulai ASC";
$jadwal = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>CRUD Jadwal LAB</title>
<style>
  body { font-family: Arial; background: #f8f9fa; margin: 20px; }
  h1 { color: teal; text-align: center; }
  form, table { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 0 10px #ccc; margin-bottom: 20px; }
  label { font-weight: bold; }
  input, select { width: 100%; padding: 8px; margin: 5px 0 10px; border: 1px solid #ccc; border-radius: 5px; }
  button { background: teal; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
  button:hover { background: #007b7b; }
  table { width: 100%; border-collapse: collapse; }
  th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
  th { background: teal; color: white; }
  img { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; }
  .filter { margin-bottom: 15px; text-align: right; }
  a { color: red; text-decoration: none; }
  .edit { color: blue; text-decoration: none; }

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


<h1>Manajemen Jadwal LAB</h1>

<div class="filter">
  <form method="get">
    <label>Pilih Hari: </label>
    <select name="hari" onchange="this.form.submit()">
      <option value="Semua" <?= $filterHari == 'Semua' ? 'selected' : '' ?>>Semua</option>
      <?php
      $hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
      foreach ($hariList as $h) {
        $sel = ($filterHari == $h) ? 'selected' : '';
        echo "<option value='$h' $sel>$h</option>";
      }
      ?>
    </select>
  </form>
</div>

<form method="post">
  <h3>Tambah Jadwal</h3>
  <label>Hari</label>
  <select name="hari" required>
    <?php foreach ($hariList as $h) echo "<option value='$h'>$h</option>"; ?>
  </select>

  <label>Mata Pelajaran</label>
  <input type="text" name="mapel" required>

  <label>Guru</label>
  <select name="guru_id" required>
    <option value="">-- Pilih Guru --</option>
    <?php while ($g = $guruList->fetch_assoc()) {
      echo "<option value='{$g['id']}'>{$g['nama']}</option>";
    } ?>
  </select>

  <label>Jam Mulai</label>
  <input type="time" name="jam_mulai" required>

  <label>Jam Selesai</label>
  <input type="time" name="jam_selesai" required>

  <button type="submit" name="tambah">Tambah</button>
</form>

<table>
  <tr>
    <th>ID</th>
    <th>Hari</th>
    <th>Mapel</th>
    <th>Guru</th>
    <th>Jam Mulai</th>
    <th>Jam Selesai</th>
    <th>Foto</th>
    <th>Aksi</th>
  </tr>
  <?php while ($row = $jadwal->fetch_assoc()) { ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['hari'] ?></td>
    <td><?= $row['mapel'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['jam_mulai'] ?></td>
    <td><?= $row['jam_selesai'] ?></td>
    <td><img src="<?= $row['foto'] ?>" alt="Foto Guru"></td>
    <td>
      <a class="edit" href="edit_jadwal.php?id=<?= $row['id'] ?>">✏️ Edit</a> |
      <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')">🗑️ Hapus</a>
    </td>
  </tr>
  <?php } ?>
</table>

</body>
</html>
