<?php include('koneksi.php'); require_once __DIR__ . '/auth.php'; ?>

<!DOCTYPE html>
<html>
<head>
        <meta charset="utf-8">
        <title>Transaksi - MotorBekas</title>
        <link rel="stylesheet" href="assets/style.css">
</head>
<body class="black-text">
<?php include 'header.php'; ?>

<div class="container">
    <div class="card">
        <h2>Transaksi Penjualan Sepeda Motor Bekas</h2>

        <form method="POST" class="form-row">
            <label>Pilih Motor:</label>
            <select name="id_motor" required>
                <option value="">--Pilih--</option>
                <?php
                $data = mysqli_query($conn, "SELECT * FROM motor");
                while ($row = mysqli_fetch_assoc($data)) {
                        $idm = intval($row['id_motor']);
                        $merk = h($row['merk']);
                        $tipe = h($row['tipe']);
                        $stok = intval($row['stok']);
                        echo "<option value='" . $idm . "'>" . $merk . " " . $tipe . " (Stok: " . $stok . ")</option>";
                }
                ?>
            </select>
            <label>Jumlah:</label>
            <input type="number" name="jumlah" required>
            <div class="actions">
                <button type="submit" name="jual" class="btn btn-primary">Proses Transaksi</button>
            </div>
        </form>

<?php
// Handle new sale
if (isset($_POST['jual'])) {
    $id_motor = isset($_POST['id_motor']) ? intval($_POST['id_motor']) : 0;
    $jumlah = isset($_POST['jumlah']) ? intval($_POST['jumlah']) : 0;

    if ($id_motor <= 0 || $jumlah <= 0) {
        echo "<p>Input tidak valid.</p>";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM motor WHERE id_motor = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_motor);
        mysqli_stmt_execute($stmt);

        if (function_exists('mysqli_stmt_get_result')) {
            $res = mysqli_stmt_get_result($stmt);
            $data = $res ? mysqli_fetch_assoc($res) : null;
        } else {
            mysqli_stmt_store_result($stmt);
            mysqli_stmt_bind_result($stmt, $col_id_motor, $col_merk, $col_tipe, $col_tahun, $col_harga, $col_stok);
            if (mysqli_stmt_fetch($stmt)) {
                $data = [
                    'id_motor' => $col_id_motor,
                    'merk' => $col_merk,
                    'tipe' => $col_tipe,
                    'tahun' => $col_tahun,
                    'harga' => $col_harga,
                    'stok' => $col_stok,
                ];
            } else {
                $data = null;
            }
        }

        if (!$data) {
            echo "<p>Data motor tidak ditemukan.</p>";
        } elseif ($data['stok'] >= $jumlah) {
            $total = $data['harga'] * $jumlah;
            $tanggal = date('Y-m-d');

            $ins = mysqli_prepare($conn, "INSERT INTO transaksi (id_motor, tanggal, jumlah, total) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, "isii", $id_motor, $tanggal, $jumlah, $total);
            mysqli_stmt_execute($ins);
            mysqli_stmt_close($ins);

            $upd = mysqli_prepare($conn, "UPDATE motor SET stok = stok - ? WHERE id_motor = ?");
            mysqli_stmt_bind_param($upd, "ii", $jumlah, $id_motor);
            mysqli_stmt_execute($upd);

            echo "<p>Transaksi berhasil! Total: Rp " . number_format($total) . "</p>";
        } else {
            echo "<p>Stok tidak mencukupi!</p>";
        }
    }
}
?>
<?php
// Handle transaction deletion (restore stock)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_transaksi'])) {
    $tid = intval($_POST['delete_transaksi']);
    if ($tid > 0) {
        // get transaction details
        $s = mysqli_prepare($conn, "SELECT id_motor, jumlah FROM transaksi WHERE id_transaksi = ?");
        if ($s) {
            mysqli_stmt_bind_param($s, "i", $tid);
            mysqli_stmt_execute($s);
            mysqli_stmt_bind_result($s, $tmotor, $tjumlah);
            if (mysqli_stmt_fetch($s)) {
                mysqli_stmt_close($s);
                // delete transaction
                $d = mysqli_prepare($conn, "DELETE FROM transaksi WHERE id_transaksi = ?");
                if ($d) { mysqli_stmt_bind_param($d, "i", $tid); mysqli_stmt_execute($d); mysqli_stmt_close($d); }
                // restore stock
                $u = mysqli_prepare($conn, "UPDATE motor SET stok = stok + ? WHERE id_motor = ?");
                if ($u) { mysqli_stmt_bind_param($u, "ii", $tjumlah, $tmotor); mysqli_stmt_execute($u); mysqli_stmt_close($u); }
            } else {
                mysqli_stmt_close($s);
            }
        }
    }
    // reload to reflect changes
    header('Location: transaksi.php'); exit;
}
?>
<h3>Riwayat Transaksi</h3>
<table class="table">
    <thead><tr><th>ID</th><th>Motor</th><th>Tanggal</th><th>Jumlah</th><th>Total</th></tr></thead>
    <tbody>
    <?php
        $sql = "SELECT t.*, m.merk, m.tipe FROM transaksi t JOIN motor m ON t.id_motor = m.id_motor ORDER BY t.id_transaksi DESC";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $idt = intval($row['id_transaksi']);
            $merk = h($row['merk']);
            $tipe = h($row['tipe']);
            $tanggal = h($row['tanggal']);
            $jumlah = intval($row['jumlah']);
            $total = intval($row['total']);

            // motor label for modal message (escaped)
            $motor_label = $merk . ' ' . $tipe;

            echo '<tr>'
                . '<td>' . $idt . '</td>'
                . '<td>' . $motor_label . '</td>'
                . '<td>' . $tanggal . '</td>'
                . '<td>' . $jumlah . '</td>'
                . '<td>Rp ' . number_format($total) . '</td>'
                . "<td><button class=\"btn-delete-icon\" data-id=\"$idt\" data-motor=\"".htmlspecialchars($motor_label,ENT_QUOTES)."\">".
                    '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path fill="#fff" d="M3 6h18v2H3V6zm2 3h14l-1 11H6L5 9zm4-7h6l1 2H6l1-2z"/></svg>' . "</button></td>" .
                '</tr>';
        }
    ?>
    </tbody>
</table>
 
<!-- Hidden form and confirmation modal for deleting a transaction -->
<form id="hidden-delete-trans-form" method="POST" style="display:none"></form>
<div id="confirmTransModal" class="modal-backdrop">
    <div class="modal-card">
        <p id="confirmTransMessage" class="modal-message"></p>
        <div class="modal-actions">
            <button id="confirmTransCancel" class="btn-cancel">Batal</button>
            <button id="confirmTransYes" class="btn-yes">Iya</button>
        </div>
    </div>
</div>

<script>
// Transaction delete modal handling
(function(){
    const modal = document.getElementById('confirmTransModal');
    const msg = document.getElementById('confirmTransMessage');
    const btnYes = document.getElementById('confirmTransYes');
    const btnCancel = document.getElementById('confirmTransCancel');
    const hiddenForm = document.getElementById('hidden-delete-trans-form');

    function showModal(motor, id){
        msg.textContent = 'Apakah Anda benar ingin menghapus transaksi untuk "' + motor + '"?';
        btnYes.dataset.id = id;
        modal.style.display = 'flex';
    }
    function hideModal(){ modal.style.display = 'none'; }

    document.querySelectorAll('.btn-delete-icon').forEach(function(b){
        b.addEventListener('click', function(e){ e.preventDefault(); showModal(this.dataset.motor, this.dataset.id); });
    });

    btnCancel.addEventListener('click', function(e){ e.preventDefault(); hideModal(); });
    btnYes.addEventListener('click', function(e){ e.preventDefault(); var id = this.dataset.id; hiddenForm.innerHTML = ''; var input = document.createElement('input'); input.type='hidden'; input.name='delete_transaksi'; input.value=id; hiddenForm.appendChild(input); hiddenForm.submit(); });
    window.addEventListener('click', function(e){ if(e.target === modal){ hideModal(); }});
})();
</script>
    </div> <!-- card -->
</div> <!-- container -->

<?php include 'footer.php'; ?>
</body>
</html>