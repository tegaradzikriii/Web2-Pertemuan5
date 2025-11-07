<?php
include 'database.php';
$db = new Database;
$detail= $db-> editData ($_GET['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
</head>
<body>
    <div class="container mt-3">
        <!-- menambahkan teks judul -->
        <h1>00P PHP CRUD</h1>
        <h4>Edit Data</h4>
        <hr class="mt-0">
        <!-- membuat form input data user -->
        <form method="POST" action="proses.php?aksi-update">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama">
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat"> </textarea>
            </div>
            <div class="mb-3">
                <label for="nohp" class="form-label">No HP</label>
                <input type="text" class="form-control" id="nohp" name="nohp">
            </div>
            <button type="submit" class="btn btn-súccess">Simpan</button>
        </form>
    </div>
</body>
</html>