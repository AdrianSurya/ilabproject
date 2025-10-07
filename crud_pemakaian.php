<?php
$conn = new mysqli("localhost", "root", "", "jadwal_lab");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Tambah data
if (isset($_POST['tambah'])) {
  $kelas = $conn->real_escape_string($_POST['kelas']);
  $hari = $conn->real_escape_string($_POST['hari']);
  $conn->query("INSERT INTO pemakaian (kelas, hari) VALUES ('$kelas', '$hari')");
  header("Location: crud_pemakaian.php");
  exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
  $id = (int)$_GET['hapus'];
  $conn->query("DELETE FROM pemakaian WHERE id=$id");
  header("Location: crud_pemakaian.php");
  exit;
}

// Update data
if (isset($_POST['update'])) {
  $id = (int)$_POST['id'];
  $kelas = $conn->real_escape_string($_POST['kelas']);
  $hari = $conn->real_escape_string($_POST['hari']);
  $conn->query("UPDATE pemakaian SET kelas='$kelas', hari='$hari' WHERE id=$id");
  header("Location: crud_pemakaian.php");
  exit;
}

// Filter hari
$filterHari = $_GET['hari'] ?? 'Semua';
$hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];

$sql = "SELECT * FROM pemakaian";
if ($filterHari !== 'Semua') $sql .= " WHERE hari='$filterHari'";
$sql .= " ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>CRUD Pemakaian Lab</title>
<style>
  body {font-family: Arial; background: #f2f6f7; margin: 20px;}
  .container {background: #fff; padding: 20px; border-radius: 8px; max-width: 800px; margin: auto; box-shadow: 0 5px 15px rgba(0,0,0,0.1);}
  h1 {color: teal; text-align: center;}
  form {display: flex; gap: 10px; flex-wrap: wrap; justify-content: center;}
  input, select {padding: 8px; border: 1px solid #ccc; border-radius: 6px;}
  button {background: teal; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer;}
  table {width: 100%; margin-top: 20px; border-collapse: collapse;}
  th, td {padding: 10px; border-bottom: 1px solid #ddd; text-align: center;}
  th {background: teal; color: white;}
  .actions a {text-decoration: none; margin: 0 5px;}
  .filter {text-align: right; margin-bottom: 10px;}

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

<div class="container">
  <h1>Manajemen Pemakaian Lab</h1>

  <div class="filter">
    <form method="get">
      <label>Filter Hari:</label>
      <select name="hari" onchange="this.form.submit()">
        <option value="Semua">Semua</option>
        <?php foreach ($hariList as $h) { $s = ($filterHari == $h)?'selected':''; echo "<option value='$h' $s>$h</option>"; } ?>
      </select>
    </form>
  </div>

  <form method="post">
    <input type="hidden" name="id" id="id">
    <input type="text" name="kelas" placeholder="Nama Kelas" required>
    <select name="hari" required>
      <option value="">-- Pilih Hari --</option>
      <?php foreach ($hariList as $h) echo "<option value='$h'>$h</option>"; ?>
    </select>
    <button type="submit" name="tambah">Tambah</button>
  </form>

  <table>
    <thead><tr><th>#</th><th>Hari</th><th>Kelas</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php $no=1; while($row = $result->fetch_assoc()){ ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['hari'] ?></td>
        <td><?= $row['kelas'] ?></td>
        <td class="actions">
          <form method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="text" name="kelas" value="<?= $row['kelas'] ?>" required>
            <select name="hari" required>
              <?php foreach ($hariList as $h) {
                $sel = ($row['hari'] == $h) ? 'selected' : '';
                echo "<option value='$h' $sel>$h</option>";
              } ?>
            </select>
            <button type="submit" name="update">Simpan</button>
          </form>
          <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')" style="color:red;">🗑️</a>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
