<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM transaksi
WHERE id='$id'
");

$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Transaksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    color:white;
    padding:30px;
}

.card{
    background:#1e293b;
    border:none;
    border-radius:20px;
    padding:30px;
}

.form-control,
.form-select{
    background:#111827;
    border:none;
    color:white;
}

.form-control:focus,
.form-select:focus{
    background:#111827;
    color:white;
    box-shadow:none;
}

</style>

</head>

<body>

<div class="card">

<h2 class="mb-4">
Edit Transaksi
</h2>

<form action="update.php" method="POST">

<input type="hidden"
       name="id"
       value="<?= $d['id'] ?>">

<div class="mb-3">

<label>Tanggal</label>

<input type="date"
       name="tanggal"
       class="form-control"
       value="<?= $d['tanggal'] ?>">

</div>

<div class="mb-3">

<label>Keterangan</label>

<input type="text"
       name="keterangan"
       class="form-control"
       value="<?= $d['keterangan'] ?>">

</div>

<div class="mb-3">

<label>Jenis</label>

<select name="jenis"
        class="form-select">

<option <?= $d['jenis']=="Pemasukan" ? "selected" : "" ?>>
Pemasukan
</option>

<option <?= $d['jenis']=="Pengeluaran" ? "selected" : "" ?>>
Pengeluaran
</option>

</select>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input type="number"
       name="jumlah"
       class="form-control"
       value="<?= $d['jumlah'] ?>">

</div>

<button type="submit"
        class="btn btn-success w-100">

Update Transaksi

</button>

</form>

</div>

</body>
</html>