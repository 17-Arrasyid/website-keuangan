<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['id_user'];

$data = mysqli_query($conn,
"SELECT * FROM transaksi
WHERE user_id='$user_id'
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#0f172a;color:white;padding:30px;">

<h2 class="mb-4">Riwayat Transaksi</h2>

<table class="table table-dark table-bordered">
<tr>
<th>Tanggal</th>
<th>Keterangan</th>
<th>Jenis</th>
<th>Jumlah</th>
<th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>
<tr>
<td><?= $d['tanggal'] ?></td>
<td><?= $d['keterangan'] ?></td>
<td><?= $d['jenis'] ?></td>
<td>Rp <?= number_format($d['jumlah']) ?></td>
<td>

	<a href="edit.php?id=<?= $d['id'] ?>"
	class="btn btn-warning btn-sm me-2">
	Edit

	</a>

    <a href="hapus.php?id=<?= $d['id'] ?>"
       class="btn btn-danger btn-sm">

        Hapus

    </a>

</td>
</tr>
<?php } ?>

</table>

</body>
</html>