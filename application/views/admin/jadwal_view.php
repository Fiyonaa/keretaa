<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Jadwal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Daftar Jadwal Kereta</h2>
        <a href="<?php echo site_url('admin/tambah_jadwal'); ?>" class="btn btn-success mb-3">Tambah Jadwal Baru</a>
        <a href="<?php echo site_url('admin'); ?>" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>
        <?php if (!empty($jadwal)): ?>
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Kereta</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Keberangkatan</th>
                    <th>Kedatangan</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1;
                    foreach ($jadwal as $j):
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $j['nama_kereta']; ?></td>
                    <td><?php echo $j['asal_stasiun']; ?></td>
                    <td><?php echo $j['tujuan_stasiun']; ?></td>
                    <td><?php echo date_format(new DateTime($j['tanggal']), 'd/m/Y'); ?></td>
                    <td><?php echo date_format(new DateTime($j['keberangkatan']), 'H:i'); ?></td>
                    <td><?php echo date_format(new DateTime($j['kedatangan']), 'H:i'); ?></td>
                    <td><?php echo number_format($j['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="<?php echo site_url('admin/edit_jadwal/' . $j['id_jadwal']); ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?php echo site_url('admin/delete_jadwal/' . $j['id_jadwal']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info" role="alert">
            Belum ada jadwal kereta yang ditambahkan.
        </div>
        <?php endif; ?>
    </div>

</body>
</html>