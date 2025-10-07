<?php
$conn = new mysqli("localhost", "root", "", "jadwal_lab");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Ambil ID jadwal
$id = $_GET['id'] ?? 0;

// Ambil data jadwal
$jadwal = $conn->query("SELECT * FROM jadwal WHERE id=$id")->fetch_assoc();

// Ambil daftar guru
$guruList = $conn->query("SELECT * FROM guru ORDER BY nama ASC");

if (isset($_POST['update'])) {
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Jadwal</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; padding: 20px; }
    form { background: white; padding: 20px; border-radius: 10px; width: 400px; margin: auto; box-shadow: 0 0 10px #ccc; }
    input, select { width: 100%; padding: 8px; margin: 5px 0 10px; border-radius: 5px; border: 1px solid #ccc; }
    button { background: teal; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #008080; }
  </style>
</head>
<body>

<h2 style="text-align:center; color:teal;">Edit Jadwal</h2>

<form method="post">
  <label>Hari</label>
  <select name="hari" required>
    <?php 
      $hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
      foreach ($hariList as $h) {
        $sel = ($jadwal['hari'] == $h) ? 'selected' : '';
        echo "<option value='$h' $sel>$h</option>";
      }
    ?>
  </select>

  <label>Mata Pelajaran</label>
  <input type="text" name="mapel" value="<?= $jadwal['mapel'] ?>" required>

  <label>Guru</label>
  <select name="guru_id" required>
    <?php while ($g = $guruList->fetch_assoc()) {
      $sel = ($jadwal['guru_id'] == $g['id']) ? 'selected' : '';
      echo "<option value='{$g['id']}' $sel>{$g['nama']}</option>";
    } ?>
  </select>

  <label>Jam Mulai</label>
  <input type="time" name="jam_mulai" value="<?= $jadwal['jam_mulai'] ?>" required>

  <label>Jam Selesai</label>
  <input type="time" name="jam_selesai" value="<?= $jadwal['jam_selesai'] ?>" required>

  <button type="submit" name="update">Simpan Perubahan</button>
</form>

</body>
</html>
