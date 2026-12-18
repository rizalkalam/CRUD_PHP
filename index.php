<?php

    require "fuction.php";

    // query() aman saat DB mati: mengembalikan array kosong
    $datasiswa2 = query("SELECT * FROM tb_siswa");


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar PHP Dasar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <style>
        body {
            width: 100%;
            height: 100vh;
            background-color: skyblue;
        }

        h1 {
            font-weight: 800;
        }

        .container {
            margin-top: 90px;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        h1 {
            width: 100%;
            text-align: center;
        }

        tbody tr:nth-child(odd) {
            background-color: #f5f5f5;
        }
        
    </style>
</head>

<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<?php
    include "navbar.php";
?>
    <div class="container">
        <h1>DATA SISWA</h1>
        <?php if (!$db_ok): ?>
            <div class="alert alert-warning text-center" role="alert">
                Database sedang tidak tersedia. Silakan coba beberapa saat lagi.
            </div>
        <?php endif; ?>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">

                    
                <table class="table table-bordered" style="text-align: center; vertical-align: middle; font-weight: bold; font-size: 19px;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Umur</th>
                    <th>Aksi</th>
                    
                </tr>
            </thead>
            
                </div>
            </div>
        </div>
    </div>   
            <tbody>
                <?php 
                $no =1;
                foreach($datasiswa2 as $siswa) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <img src="image/<?= htmlspecialchars($siswa["foto"]); ?>" alt="<?= htmlspecialchars($siswa["nama"]); ?>" width="80" height="80" style="object-fit: cover; border-radius: 8px;">
                        </td>
                        <td><?= $siswa["nama"]; ?></td>
                        <td><?= $siswa["alamat"]; ?></td>
                        <td><?= $siswa["umur"]; ?></td>
                        
                        <td>
                        <!-- <img src=img/<?= $siswa["foto"]; ?> alt="<?= $siswa["nama"]; ?>" width="100" height="100"> !-->
                        <a type="button" class="btn btn-info" href="" data-bs-toggle="modal" data-bs-target="#exampleModal<?= $siswa['id']; ?>">Detail</a>
                            <a type="button" class="btn btn-warning" font-weight: bold;  href="ubah.php?id=<?=$siswa['id']?>">Ubah</a>
                            <a type="button" class="btn btn-danger" href="hapus.php?id=<?=$siswa['id']?>" onclick="return confirm('Yakin Ingin Menghapus Data?');" class="btn btn-danger float-md-none">Hapus</a>
                        </td>
                        <!-- <td><a type="button" href="delete.php?id=<?=$siswa['id']?>" onclick="return confirm('Yakin Ingin Menghapus Data?');" class="btn btn-danger float-md-none">Delete</a></td> !-->


                    </tr>
                    <!-- Modal -->
                <div class="modal fade" id="exampleModal<?= $siswa['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Detail Data Siswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
            <div class="modal-body">
            <div class="form-group">
                                <label for="">Nama</label>
                                <input type="text" class="form-control" name="nama" id="nama" value="<?= $siswa['nama']; ?>" readonly>
                            </div>

        <div class="form-group">
            <label for="">Umur</label>
            <input type="text" class="form-control" name="umur" id="umur" value="<?= $siswa['umur']; ?>" readonly>
            </div>

            <div class="form-group">
            <label for="">Alamat</label>
            <input type="text" class="form-control" name="alamat" id="alamat" value="<?= $siswa['alamat']; ?>" readonly>
            </div>

            <div class="form-group">
            <label for="">Foto</label> &nbsp; &nbsp; 
            <img src="image/<?= $siswa["foto"]; ?>" width="100" height="100">
            </div>
            </div> 
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a type="button" class="btn btn-warning" font-weight: bold;  href="ubah.php?id=<?=$siswa['id']?>">Ubah</a>
        </div>
    </div>
    </div>
</div>
        <?php endforeach; ?>
        </tbody>
        </table>
        <td> 
        <a type="button" class="btn btn-primary float-end mb-3 w-100" href="tambah.php">Tambah data baru</a>
        
    </div>
</body>

</html>