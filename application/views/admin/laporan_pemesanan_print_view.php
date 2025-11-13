<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemesanan Tiket</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-size: 12px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid mt-5">
        <h2 class="text-center mb-4">Laporan Pemesanan Tiket Kereta</h2>
        <p class="text-center">Tanggal Cetak: <?php echo date('d F Y H:i:s'); ?></p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark text-center">
                    <tr>
                        <th>No.</th>
                        <th>ID Pesan</th>
                        <th>Nama Pemesan</th>
                        <th>NIK</th>
                        <th>Nama Kereta</th>
                        <th>Rute</th>
                        <th>Tanggal & Waktu</th>
                        <th>Jumlah Penumpang</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pemesanan)): ?>
                    <tr>
                        <td colspan="10" class="text-center">Tidak ada data pemesanan untuk dicetak.</td>
                    </tr>
                    <?php else: ?>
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
                        <td class="text-center">Rp <?php echo number_format($p['total_bayar'], 0, ',', '.'); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($p['status_bayar']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html> 