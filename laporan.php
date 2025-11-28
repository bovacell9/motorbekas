<?php include('koneksi.php'); require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan - MotorBekas</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="black-text">
<?php include 'header.php'; ?>

<div class="container">
  <div class="card">
    <h2>Laporan Penjualan Sepeda Motor Bekas</h2>

    <?php
     $sql = "SELECT t.*, m.merk, m.tipe
        FROM transaksi t JOIN motor m ON t.id_motor=m.id_motor
        ORDER BY tanggal DESC";

     $result = mysqli_query($conn, $sql);
     if (!$result) {
         echo "<p class=\"muted\">Error saat mengambil data: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
     } else {
         $no = 1;
         $grandtotal = 0;
         echo '<table class="table">';
         echo '<thead><tr><th>No</th><th>Merk</th><th>Tipe</th><th>Tanggal</th><th>Jumlah</th><th>Total</th></tr></thead>';
         echo '<tbody>';
         while ($row = mysqli_fetch_assoc($result)) {
             $merk = htmlspecialchars($row['merk']);
             $tipe = htmlspecialchars($row['tipe']);
             $tanggal = htmlspecialchars($row['tanggal']);
             $jumlah = intval($row['jumlah']);
             $total = intval($row['total']);

             echo '<tr>';
             echo '<td>' . $no . '</td>';
             echo '<td>' . $merk . '</td>';
             echo '<td>' . $tipe . '</td>';
             echo '<td>' . $tanggal . '</td>';
             echo '<td>' . $jumlah . '</td>';
             echo '<td>Rp ' . number_format($total) . '</td>';
             echo '</tr>';

             $grandtotal += $total;
             $no++;
         }
         echo '<tr><th colspan="5">Total Penjualan</th><th>Rp ' . number_format($grandtotal) . '</th></tr>';
         echo '</tbody></table>';
     }
    ?>

  </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>