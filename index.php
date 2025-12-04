<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        body{
            font-family: "Segoe UI", Arial;
            background:#f4f7fb;
            margin:0;
        }
        h2{
            text-align:center;
            margin:25px 0;
            color:#222;
            letter-spacing:1px;
        }
        .container{
            width:75%;
            margin:auto;
            background:#ffffff;
            padding:20px;
            border-radius:12px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
            border:1px solid #e5e7eb;
        }
        table{
            width:100%;
            border-collapse:separate;
            border-spacing:0 6px;
        }
        th{
            background:#0ea5e9;
            color:white;
            padding:10px;
            font-size:13px;
            border-radius:6px;
        }
        td{
            padding:12px 8px;
            background:white;
            border-bottom:1px solid #e5e7eb;
            font-size:13px;
            text-align:center;
        }
        tr:hover td{
            background:#f0f9ff;
        }
        img{
            width:55px;
            height:55px;
            object-fit:cover;
            border-radius:8px;
            border:1px solid #ccc;
        }
        .btn{
            padding:6px 12px;
            background:#0ea5e9;
            color:white;
            text-decoration:none;
            border-radius:6px;
            font-size:12px;
            transition:0.2s;
        }
        .btn:hover{ background:#0284c7; }
        .del{ background:#ef4444; }
        .del:hover{ background:#b91c1c; }

        .top-btn{
            margin-bottom:12px;
            display:inline-block;
            background:#10b981;
        }
        .top-btn:hover{
            background:#059669;
        }
    </style>
</head>
<body>

<h2>📚 DATA MAHASISWA</h2>

<div class="container">
    <a href="create.php" class="btn top-btn">+ Tambah Data</a>

    <table>
        <tr>
            <th>Foto</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Alamat</th><th>Aksi</th>
        </tr>

        <?php
        $q = mysqli_query($conn, "SELECT * FROM mahasiswa");
        while($m = mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><img src="uploads/<?= $m['gambar'] ?>"></td>
            <td><?= $m['nim'] ?></td>
            <td><?= $m['nama'] ?></td>
            <td><?= $m['prodi'] ?></td>
            <td><?= $m['alamat'] ?></td>
            <td>
                <a class="btn" href="edit.php?nim=<?= $m['nim'] ?>">Edit</a>
                <a class="btn del" onclick="return confirm('Hapus data ini?')" 
                   href="delete.php?nim=<?= $m['nim'] ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
