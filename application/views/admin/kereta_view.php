<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kereta</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Daftar Kereta</h2>
        <a href="<?php echo site_url('admin/tambah_kereta'); ?>" class="btn btn-success mb-3">Tambah Kereta Baru</a>
        <a href="<?php echo site_url('admin'); ?>" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama Kereta</th>
                    <th>Jumlah Gerbong</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1; // Tambahkan counter di sini
                    foreach ($kereta as $k):
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $k['nama_kereta']; ?></td>
                    <td><?php echo $k['jumlah_gerbong']; ?></td>
                    <td>
                        <a href="<?php echo site_url('admin/edit_kereta/' . $k['id_kereta']); ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?php echo site_url('admin/delete_kereta/' . $k['id_kereta']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>