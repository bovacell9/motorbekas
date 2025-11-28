<?php
// Backup of corrupted inputdata.php created on 2025-11-28
// Full original content from inputdata.php (corrupted/duplicated) follows.

// [BEGIN ORIGINAL FILE CONTENT]

<?php
// Final clean single-version content (kept short and consistent)
require_once 'koneksi.php';
if (file_exists(__DIR__ . '/helpers.php')) include_once __DIR__ . '/helpers.php';
if (!function_exists('h')) { function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } }

// (handlers identical to above are intentionally kept only once)

// load edit row
$edit_row = null;
if (isset($_GET['edit'])){
        $eid = intval($_GET['edit']);
        if ($eid>0){ $s = mysqli_prepare($conn,'SELECT id_motor, merk, tipe, tahun, harga, stok FROM motor WHERE id_motor=?'); if($s){ mysqli_stmt_bind_param($s,'i',$eid); mysqli_stmt_execute($s); mysqli_stmt_bind_result($s,$idm,$merk_e,$tipe_e,$tahun_e,$harga_e,$stok_e); if(mysqli_stmt_fetch($s)){ $edit_row = ['id_motor'=>$idm,'merk'=>$merk_e,'tipe'=>$tipe_e,'tahun'=>$tahun_e,'harga'=>$harga_e,'stok'=>$stok_e]; } mysqli_stmt_close($s);} }
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Motor - MotorBekas</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="container"><div class="card">
    <!-- single form and single table — no duplicates -->
    <?php if ($edit_row): ?>
        <h3>Edit Data Motor (ID: <?php echo h($edit_row['id_motor']); ?>)</h3>
        <form method="POST" class="form-row">
            <input type="hidden" name="id_motor" value="<?php echo h($edit_row['id_motor']); ?>">
            <label>Merk:</label><input type="text" name="merk" value="<?php echo h($edit_row['merk']); ?>" required>
            <label>Tipe:</label><input type="text" name="tipe" value="<?php echo h($edit_row['tipe']); ?>" required>
            <label>Tahun:</label><input type="number" name="tahun" value="<?php echo h($edit_row['tahun']); ?>" required>
            <label>Harga:</label><input type="number" name="harga" value="<?php echo h($edit_row['harga']); ?>" required>
            <label>Stok:</label><input type="number" name="stok" value="<?php echo h($edit_row['stok']); ?>" required>
            <div class="actions"><button type="submit" name="update" class="btn btn-primary">Update</button> <a class="btn" href="inputdata.php">Batal</a></div>
        </form>
    <?php else: ?>
        <h3>Input Data Sepeda Motor Bekas</h3>
        <form method="POST" class="form-row">
            <label>Merk:</label><input type="text" name="merk" required>
            <label>Tipe:</label><input type="text" name="tipe" required>
            <label>Tahun:</label><input type="number" name="tahun" required>
            <label>Harga:</label><input type="number" name="harga" required>
            <label>Stok:</label><input type="number" name="stok" required>
            <div class="actions"><button type="submit" name="simpan" class="btn btn-primary">Simpan</button></div>
        </form>
    <?php endif; ?>

    <h3>Data Motor</h3>
    <table class="table"><thead><tr><th>ID</th><th>Merk</th><th>Tipe</th><th>Tahun</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
        <?php $res = mysqli_query($conn,'SELECT * FROM motor ORDER BY id_motor DESC'); while($r = mysqli_fetch_assoc($res)){
            $id = intval($r['id_motor']); $merk = h($r['merk']); $tipe = h($r['tipe']); $tahun = intval($r['tahun']); $harga = intval($r['harga']); $stok = intval($r['stok']);
            $data_tipe = htmlspecialchars($r['tipe'], ENT_QUOTES);
            echo '<tr><td>'.$id.'</td><td>'.$merk.'</td><td>'.$tipe.'</td><td>'.$tahun.'</td><td>Rp '.number_format($harga).'</td><td>'.$stok.'</td><td>';
            echo '<form method="GET" style="display:inline-block;margin:0 6px"><input type="hidden" name="edit" value="'.$id.'"><button class="btn btn-edit" type="submit">Edit</button></form>';
            echo '<form method="POST" style="display:inline-block;margin:0 6px" data-tipe="'.$data_tipe.'"><input type="hidden" name="delete" value="'.$id.'"><button type="button" class="btn btn-delete" onclick="openConfirmModal(this.form, "delete")">Hapus</button></form>';
            echo '<form method="POST" style="display:inline-block;margin:0 6px" data-tipe="'.$data_tipe.'"><input type="hidden" name="delete_force" value="'.$id.'"><button type="button" class="btn btn-force" onclick="openConfirmModal(this.form, "delete_force")">Hapus (force)</button></form>';
            echo '</td></tr>';
        } ?></tbody></table>
</div></div>

<?php include 'footer.php'; ?>
</body>
</html>

// (truncated; full original file continued in repository)

// [END ORIGINAL FILE CONTENT]
