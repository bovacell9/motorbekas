<?php
/*
	Backup of corrupted `inputdata.php` captured before replacement.
	This file contains the original corrupted content for reference.
*/

?>
<?php
// Handlers before any output
require_once __DIR__ . '/koneksi.php';

// Insert new motor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
		$merk = isset($_POST['merk']) ? trim($_POST['merk']) : '';
		$tipe = isset($_POST['tipe']) ? trim($_POST['tipe']) : '';
		$tahun = isset($_POST['tahun']) ? intval($_POST['tahun']) : 0;
		$harga = isset($_POST['harga']) ? intval($_POST['harga']) : 0;
		$stok = isset($_POST['stok']) ? intval($_POST['stok']) : 0;

		$stmt = mysqli_prepare($conn, "INSERT INTO motor (merk, tipe, tahun, harga, stok) VALUES (?, ?, ?, ?, ?)");
		if ($stmt) {
				mysqli_stmt_bind_param($stmt, "ssiii", $merk, $tipe, $tahun, $harga, $stok);
				mysqli_stmt_execute($stmt);
				mysqli_stmt_close($stmt);
		}

		header('Location: inputdata.php');
		exit;
}

// Update existing motor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
		$eid = isset($_POST['id_motor']) ? intval($_POST['id_motor']) : 0;
		$merk_u = isset($_POST['merk']) ? trim($_POST['merk']) : '';
		$tipe_u = isset($_POST['tipe']) ? trim($_POST['tipe']) : '';
		$tahun_u = isset($_POST['tahun']) ? intval($_POST['tahun']) : 0;
		$harga_u = isset($_POST['harga']) ? intval($_POST['harga']) : 0;
		$stok_u = isset($_POST['stok']) ? intval($_POST['stok']) : 0;

		$up = mysqli_prepare($conn, "UPDATE motor SET merk = ?, tipe = ?, tahun = ?, harga = ?, stok = ? WHERE id_motor = ?");
		if ($up) {
				mysqli_stmt_bind_param($up, "ssiiii", $merk_u, $tipe_u, $tahun_u, $harga_u, $stok_u, $eid);
				mysqli_stmt_execute($up);
				mysqli_stmt_close($up);
		}

		header('Location: inputdata.php');
		exit;
}

// Delete (safe) via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
		$del_id = intval($_POST['delete']);
		if ($del_id > 0) {
				$chk = mysqli_prepare($conn, "SELECT COUNT(*) FROM transaksi WHERE id_motor = ?");
				mysqli_stmt_bind_param($chk, "i", $del_id);
				mysqli_stmt_execute($chk);
				mysqli_stmt_bind_result($chk, $cnt);
				mysqli_stmt_fetch($chk);
				mysqli_stmt_close($chk);

				if ($cnt == 0) {
						$d = mysqli_prepare($conn, "DELETE FROM motor WHERE id_motor = ?");
						mysqli_stmt_bind_param($d, "i", $del_id);
						mysqli_stmt_execute($d);
						mysqli_stmt_close($d);
				}
		}

		header('Location: inputdata.php');
		exit;
}

// Force delete (remove transaksi then motor)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_force'])) {
		$del_id = intval($_POST['delete_force']);
		if ($del_id > 0) {
				$d1 = mysqli_prepare($conn, "DELETE FROM transaksi WHERE id_motor = ?");
				mysqli_stmt_bind_param($d1, "i", $del_id);
				mysqli_stmt_execute($d1);
				mysqli_stmt_close($d1);

				$d2 = mysqli_prepare($conn, "DELETE FROM motor WHERE id_motor = ?");
				mysqli_stmt_bind_param($d2, "i", $del_id);
				mysqli_stmt_execute($d2);
				mysqli_stmt_close($d2);
		}

		header('Location: inputdata.php');
		exit;
}

// If edit requested via GET, fetch data to prefill form
$edit_row = null;
if (isset($_GET['edit'])) {
		$edit_id = intval($_GET['edit']);
		if ($edit_id > 0) {
				$s = mysqli_prepare($conn, "SELECT id_motor, merk, tipe, tahun, harga, stok FROM motor WHERE id_motor = ?");
				mysqli_stmt_bind_param($s, "i", $edit_id);
				mysqli_stmt_execute($s);
				mysqli_stmt_bind_result($s, $idm, $merk_e, $tipe_e, $tahun_e, $harga_e, $stok_e);
				if (mysqli_stmt_fetch($s)) {
						$edit_row = [
								'id_motor' => $idm,
								'merk' => $merk_e,
								'tipe' => $tipe_e,
								'tahun' => $tahun_e,
								'harga' => $harga_e,
								'stok' => $stok_e,
						];
				}
				mysqli_stmt_close($s);
		}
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

<div class="container">
	<div class="card">
		<?php if ($edit_row): ?>
			<h3>Edit Data Motor (ID: <?php echo h($edit_row['id_motor']); ?>)</h3>
			<form method="POST" class="form-row">
				<input type="hidden" name="id_motor" value="<?php echo h($edit_row['id_motor']); ?>">
				<label>Merk:</label><input type="text" name="merk" value="<?php echo h($edit_row['merk']); ?>" required>
				<label>Tipe:</label><input type="text" name="tipe" value="<?php echo h($edit_row['tipe']); ?>" required>
				<label>Tahun:</label><input type="number" name="tahun" value="<?php echo h($edit_row['tahun']); ?>" required>
				<label>Harga:</label><input type="number" name="harga" value="<?php echo h($edit_row['harga']); ?>" required>
				<label>Stok:</label><input type="number" name="stok" value="<?php echo h($edit_row['stok']); ?>" required>
				<div class="actions">
					<button type="submit" name="update" class="btn btn-primary">Update</button>
					<a class="btn" href="inputdata.php">Batal</a>
				</div>
			</form>
		<?php else: ?>
			<h3>Input Data Sepeda Motor Bekas</h3>
			<form method="POST" class="form-row">
				<label>Merk:</label><input type="text" name="merk" required>
				<label>Tipe:</label><input type="text" name="tipe" required>
				<label>Tahun:</label><input type="number" name="tahun" required>
				<label>Harga:</label><input type="number" name="harga" required>
				<label>Stok:</label><input type="number" name="stok" required>
				<div class="actions">
					<button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
				</div>
			</form>
		<?php endif; ?>

		<h3>Data Motor</h3>
		<table class="table">
			<thead><tr><th>ID</th><th>Merk</th><th>Tipe</th><th>Tahun</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
			<tbody>
			<?php
			$result = mysqli_query($conn, "SELECT * FROM motor");
			while ($row = mysqli_fetch_assoc($result)) {
					$id_motor = intval($row['id_motor']);
					$merk = h($row['merk']);
					$tipe = h($row['tipe']);
					$tahun = intval($row['tahun']);
					$harga = intval($row['harga']);
					$stok = intval($row['stok']);

					echo '<tr>'
							. '<td>' . $id_motor . '</td>'
							. '<td>' . $merk . '</td>'
							. '<td>' . $tipe . '</td>'
							. '<td>' . $tahun . '</td>'
							. '<td>Rp ' . number_format($harga) . '</td>'
							. '<td>' . $stok . '</td>'
							. '<td>'
									. '<form class="form-inline" method="GET" style="display:inline-block;margin:0 6px">'
											. '<input type="hidden" name="edit" value="' . $id_motor . '">'
											. '<button type="submit" class="btn btn-edit">Edit</button>'
									. '</form>'
									. '<form class="form-inline" method="POST" style="display:inline-block;margin:0 6px">'
											. '<input type="hidden" name="delete" value="' . $id_motor . '">'
											. '<button type="submit" class="btn btn-delete" onclick="return confirm(\'Yakin hapus data ini?\')">Hapus</button>'
									. '</form>'
									. '<form class="form-inline" method="POST" style="display:inline-block;margin:0 6px">'
											. '<input type="hidden" name="delete_force" value="' . $id_motor . '">'
											. '<button type="submit" class="btn btn-force" onclick="return confirm(\'Hapus beserta transaksi terkait?\')">Hapus (force)</button>'
									. '</form>'
							. '</td>'
							. '</tr>';
			}
			?>
			</tbody>
		</table>

	</div> <!-- card -->
</div> <!-- container -->

<?php include 'footer.php'; ?>

</body>
</html>

<?php
/* End of corrupted original backup content */
?>

