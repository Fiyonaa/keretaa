<!doctype html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Detail Pemesanan</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

	<div class="container mt-5">
		<div class="card">
			<div class="card-header bg-primary text-white">
				<h3 class="mb-0">Detail Pemesanan #<?php echo htmlspecialchars($pemesanan['id_pesan']); ?></h3>
			</div>
			<div class="card-body">

				<a href="<?php echo site_url('admin/manajemen_pemesanan'); ?>"
					class="btn btn-secondary mb-3">Kembali</a>

				<h4 class="mb-3">Informasi Pelanggan</h4>
				<table class="table table-bordered">
					<tr>
						<th>Nama Pemesan</th>
						<td><?php echo htmlspecialchars($pemesanan['nama_pelanggan']); ?></td>
					</tr>
					<tr>
						<th>NIK Pemesan</th>
						<td><?php echo htmlspecialchars($pemesanan['nik']); ?></td>
					</tr>
				</table>

				<h4 class="mt-4 mb-3">Detail Tiket</h4>
				<table class="table table-bordered">
					<tr>
						<th>Nama Kereta</th>
						<td><?php echo htmlspecialchars($pemesanan['nama_kereta']); ?></td>
					</tr>
					<tr>
						<th>Rute</th>
						<td><?php echo htmlspecialchars($pemesanan['asal_stasiun']); ?> -
							<?php echo htmlspecialchars($pemesanan['tujuan_stasiun']); ?></td>
					</tr>
					<tr>
						<th>Tanggal Berangkat</th>
						<td><?php echo htmlspecialchars($pemesanan['tanggal']); ?></td>
					</tr>
					<tr>
						<th>Waktu Keberangkatan</th>
						<td><?php echo htmlspecialchars($pemesanan['keberangkatan']); ?></td>
					</tr>
					<tr>
						<th>Waktu Kedatangan</th>
						<td><?php echo htmlspecialchars($pemesanan['kedatangan']); ?></td>
					</tr>
					<tr>
						<th>Harga Tiket</th>
						<td><?php echo "Rp " . number_format($pemesanan['harga'], 0, ',', '.'); ?></td>
					</tr>
					<tr>
						<th>Jumlah Penumpang</th>
						<td><?php echo htmlspecialchars($pemesanan['jumlah_penumpang']); ?></td>
					</tr>
					<tr>
						<th>Total Bayar</th>
						<td><strong><?php echo "Rp " . number_format($pemesanan['total_bayar'], 0, ',', '.'); ?></strong>
						</td>
					</tr>
					<tr>
						<th>Status Pembayaran</th>
						<td>
							<?php if ($pemesanan['status_bayar'] == 'Lunas'): ?>
							<span class="badge badge-success">Lunas</span>
							<?php else: ?>
							<span class="badge badge-warning">Belum Bayar</span>
							<?php endif; ?>
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>

</body>

</html>
