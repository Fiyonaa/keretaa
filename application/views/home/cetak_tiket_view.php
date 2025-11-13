<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Elektronik</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="card-header bg-success text-white text-center">
            <h3>Pembayaran Berhasil! Tiket Anda Siap</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <p><strong>ID Pemesanan:</strong> <?php echo htmlspecialchars($pemesanan['id_pesan']); ?></p>
                    <p><strong>Nama Kereta:</strong> <?php echo htmlspecialchars($pemesanan['nama_kereta']); ?></p>
                    <p><strong>Asal Stasiun:</strong> <?php echo htmlspecialchars($pemesanan['asal_stasiun']); ?></p>
                    <p><strong>Tujuan Stasiun:</strong> <?php echo htmlspecialchars($pemesanan['tujuan_stasiun']); ?></p>
                    <p><strong>Tanggal:</strong> <?php echo htmlspecialchars($pemesanan['tanggal']); ?></p>
                    <p><strong>Jumlah Penumpang:</strong> <?php echo htmlspecialchars($pemesanan['jumlah_penumpang']); ?></p>
                    <p><strong>Total Bayar:</strong> Rp <?php echo number_format($pemesanan['total_bayar'], 0, ',', '.'); ?></p>
                    <p><strong>Kode Unik Tiket:</strong> <span class="lead"><strong><?php echo htmlspecialchars($pemesanan['kode_unik']); ?></strong></span></p>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <a href="<?php echo site_url('home'); ?>" class="btn btn-secondary">Kembali ke Jadwal</a>
        </div>
    </div>
</body>
</html>
