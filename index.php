<?php
include 'koneksi.php';
// echo "<pre>";
// print_r($jadwalAktif);
// echo "</pre>";

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>I-LAB</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <div class="header-left">
      <img src="img/assets/neskar.png" alt="Logo 1" class="logo">
      <img src="img/assets/pplg.png" alt="Logo 2" class="logo">
      <h1 class="lab">LAB 1</h1>
    </div>
    <div class="header-right">
      <div class="tanggal" id="tanggal"></div>
      <div class="jam" id="clock"></div>
    </div>
  </header>

  <div class="container">
    <div class="kiri">
  <div class="guru-section">
    <?php if($jadwalAktif) { ?>
      <img src="<?= $jadwalAktif['foto']; ?>" alt="Guru" class="guru-img">
      <div class="mapel-info">
        <h2 id="mapel"><?= $jadwalAktif['mapel']; ?></h2>
        <p id="guru"><?= $jadwalAktif['nama']; ?></p>
      </div>
    <?php } else { ?>
      <img src="img/guru/penanggung.png" alt="Penanggungjawab" class="guru-img">
      <div class="mapel-info">
        <h2>PENANGGUNGJAWAB LAB</h2>
        <p>Yusuf Efendy, S.T</p>
      </div>
    <?php } ?>
  </div> <!-- ✅ ini baru nutup guru-section -->
  <?php if ($sedangIstirahat) { ?>
  <div class="video-overlay active">
    <video autoplay muted loop>
      <source src="video/istirahat2.mp4" type="video/mp4">
      Browser kamu tidak mendukung video.
    </video>
    <div class="info">
      <div id="clock-overlay"></div>
      <h2 class="istirahat">Sedang Istirahat</h2>
    </div>
  </div>
<?php } ?>

</div> <!-- ✅ ini nutup kiri -->

    <div class="kanan">
      <div class="jadwal-grid">
        <?php
        // urutkan hari agar tampil berurutan
        $hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];

        // ambil data jadwal + guru
        $sql = "SELECT j.hari, j.mapel, j.jam_mulai, j.jam_selesai, g.nama AS guru
                FROM jadwal j
                LEFT JOIN guru g ON j.guru_id = g.id
                ORDER BY FIELD(j.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'), j.jam_mulai";
        $result = $conn->query($sql);

        // buat array per hari
        $dataPerHari = [];
        while ($row = $result->fetch_assoc()) {
          $dataPerHari[$row['hari']][] = $row;
        }

        // tampilkan per hari
        foreach ($hariList as $hari) {
          if (!isset($dataPerHari[$hari])) continue; // skip hari kosong
          echo '<div class="jadwal-item">';
          echo "<h3>$hari</h3><ul>";
          
          foreach ($dataPerHari[$hari] as $pel) {
            $mulai = substr($pel['jam_mulai'], 0, 5);
            $selesai = substr($pel['jam_selesai'], 0, 5);
            echo "<li>{$pel['mapel']} ($mulai - $selesai)</li>";
          }

          echo "</ul></div>";
        }
        ?>
        </div>

      </div>
    </div>
</div>





  <footer>
  <?php
  date_default_timezone_set('Asia/Jakarta');
  $mapHari = [
    "Sunday" => "Minggu",
    "Monday" => "Senin",
    "Tuesday" => "Selasa",
    "Wednesday" => "Rabu",
    "Thursday" => "Kamis",
    "Friday" => "Jumat",
    "Saturday" => "Sabtu"
  ];
  $hariNow = $mapHari[date('l')];

  $q = $conn->prepare("SELECT kelas FROM pemakaian WHERE hari=?");
  $q->bind_param("s", $hariNow);
  $q->execute();
  $res = $q->get_result();
  ?>

  <div class="footer-pemakaian">
    <?php if ($res->num_rows > 0) { ?>
        <?php while ($p = $res->fetch_assoc()) { ?>
          <p><?= htmlspecialchars($p['kelas']) ?></p>
        <?php } ?>
    <?php } else { ?>
      <p>Tidak ada kelas yang memakai lab hari ini.</p>
    <?php } ?>
  </div>
</footer>



  
  <script src="script.js"></script>
</body>
</html>
