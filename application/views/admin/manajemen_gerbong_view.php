<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Gerbong</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .table-action-buttons .btn {
            margin-right: 5px;
        }
    </style>
</head>
<body>

    <div class="container-fluid mt-5">
        <h2 class="text-center mb-4">Manajemen Gerbong</h2>
        <a href="<?php echo site_url('admin'); ?>" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>
        <a href="<?php echo site_url('admin/tambah_gerbong'); ?>" class="btn btn-primary mb-3">Tambah Gerbong</a>

        <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('success'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('error'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>

        <?php if (!empty($gerbong)): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>ID Gerbong</th>
                        <th>Nama Kereta</th>
                        <th>Nomor Gerbong</th>
                        <th>Jumlah Kursi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($gerbong as $g): ?>
                    <tr>
                        <td class="text-center"><?php echo $no++; ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($g['id_gerbong']); ?></td>
                        <td><?php echo htmlspecialchars($g['nama_kereta']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($g['no_gerbong']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($g['jumlah_kursi']); ?></td>
                        <td class="text-center table-action-buttons">
                            <a href="<?php echo site_url('admin/edit_gerbong/' . $g['id_gerbong']); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?php echo site_url('admin/delete_gerbong/' . $g['id_gerbong']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="alert alert-info" role="alert">
            Belum ada data Gerbong.
        </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>