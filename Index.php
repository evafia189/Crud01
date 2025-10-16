<?php
include 'koneksi.php';

// Tambah data
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $query = "INSERT INTO produk (nama, harga, stok) VALUES ('$nama', '$harga', '$stok')";
    mysqli_query($koneksi, $query);
    header("Location: index.php");
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM produk WHERE id=$id");
    header("Location: index.php");
}

// Edit data
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    mysqli_query($koneksi, "UPDATE produk SET nama='$nama', harga='$harga', stok='$stok' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Sederhana PHP & MySQL</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #eef3f9;
        }
        h1 {
            text-align: center;
            background-color: #007bff;
            color: white;
            padding: 25px 0;
            margin: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            font-size: 28px;
            letter-spacing: 1px;
        }
        .container {
            width: 80%;
            margin: 30px auto;
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        form {
            margin-bottom: 25px;
            text-align: center;
        }
        input[type="text"], input[type="number"] {
            padding: 10px;
            width: 20%;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-right: 10px;
        }
        button {
            padding: 10px 15px;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f7ff;
        }
        .aksi-form {
            display: inline;
        }
        .btn-edit {
            background-color: #28a745;
        }
        .btn-edit:hover {
            background-color: #218838;
        }
        .btn-hapus {
            background-color: #dc3545;
        }
        .btn-hapus:hover {
            background-color: #c82333;
        }
        .edit-form {
            text-align: center;
            margin-top: 30px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<h1>SISTEM CRUD DATA PRODUK</h1>

<div class="container">

    <h3 style="text-align:center;">Tambah Data Produk</h3>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Produk" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['nama']; ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= $row['stok']; ?></td>
                <td>
                    <form method="GET" class="aksi-form" style="display:inline;">
                        <input type="hidden" name="edit" value="<?= $row['id']; ?>">
                        <button type="submit" class="btn-edit">Edit</button>
                    </form>
                    <form method="GET" class="aksi-form" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?');">
                        <input type="hidden" name="hapus" value="<?= $row['id']; ?>">
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <?php
    // Form Edit Data
    if (isset($_GET['edit'])) {
        $id = $_GET['edit'];
        $data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id");
        $row = mysqli_fetch_assoc($data);
    ?>
        <div class="edit-form">
            <h3>Edit Data Produk</h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                <input type="text" name="nama" value="<?= $row['nama']; ?>" required>
                <input type="number" name="harga" value="<?= $row['harga']; ?>" required>
                <input type="number" name="stok" value="<?= $row['stok']; ?>" required>
                <button type="submit" name="edit">Simpan Perubahan</button>
            </form>
        </div>
    <?php } ?>

</div>

</body>
</html>
