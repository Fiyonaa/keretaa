<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pemesanan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Daftar Pemesanan Tiket</h2>
        <a href="<?php echo site_url('admin'); ?>" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>
        <a href="<?php echo site_url('admin/cetak_laporan_pemesanan'); ?>" class="btn btn-primary mb-3" target="_blank">Cetak Laporan</a>

        <?php if (!empty($pemesanan)): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>ID Pesan</th>
                        <th>Nama Pemesan</th>
                        <th>NIK Pemesan</th>
                        <th>Nama Kereta</th>
                        <th>Rute</th>
                        <th>Tanggal & Waktu</th>
                        <th>Jumlah Penumpang</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($pemesanan as $p): ?>
                    <tr>
                        <td class="text-center"><?php echo $no++; ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($p['id_pesan']); ?></td>
                        <td><?php echo htmlspecialchars($p['nama_pelanggan']); ?></td>
                        <td><?php echo htmlspecialchars($p['nik_penumpang']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($p['nama_kereta']); ?></td>
                        <td><?php echo htmlspecialchars($p['asal_stasiun']); ?> - <?php echo htmlspecialchars($p['tujuan_stasiun']); ?></td>
                        <td class="text-center">
                            <?php echo date('d-M-Y', strtotime($p['tanggal'])); ?><br>
                            <?php echo date('H:i', strtotime($p['keberangkatan'])); ?>
                        </td>
                        <td class="text-center"><?php echo htmlspecialchars($p['jumlah_penumpang']); ?></td>
                        <td class="text-center"><?php echo number_format($p['total_bayar'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <?php if ($p['status_bayar'] == 'Lunas'): ?>
                                <span class="badge badge-success">Lunas</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Belum Bayar</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?php echo site_url('admin/detail_pemesanan/' . $p['id_pesan']); ?>" class="btn btn-info btn-sm mb-1">Lihat</a>
                            <?php if ($p['status_bayar'] != 'Lunas'): ?>
                            <a href="<?php echo site_url('admin/update_status_bayar/' . $p['id_pesan']); ?>" class="btn btn-success btn-sm" onclick="return confirm('Apakah Anda yakin ingin mengubah status pemesanan ini menjadi Lunas?');">Lunaskan</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="alert alert-info" role="alert">
            Belum ada pemesanan tiket.
        </div>
        <?php endif; ?>
    </div>

</body>
</html>