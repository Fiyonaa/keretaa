<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Pembayaran Tiket</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
	<div class="container mt-5">
		<div class="card">
			<div class="card-header text-center">
				<h3>Konfirmasi Pembayaran</h3>
			</div>
			<div class="card-body">
				<?php if ($this->session->flashdata('success_message')): ?>
				<div class="alert alert-success" role="alert">
					<?php echo $this->session->flashdata('success_message'); ?>
				</div>
				<?php endif; ?>

				<?php if ($this->session->flashdata('error_message')): ?>
				<div class="alert alert-danger" role="alert">
					<?php echo $this->session->flashdata('error_message'); ?>
				</div>
				<?php endif; ?>

				<h4 class="mb-3">Detail Pemesanan</h4>
				<table class="table table-bordered">
					<tr>
						<td>Nomor Pemesanan</td>
						<td><?php echo htmlspecialchars($pemesanan['id_pesan']); ?></td>
					</tr>
					<tr>
						<td>Nama Kereta</td>
						<td><?php echo htmlspecialchars($pemesanan['nama_kereta']); ?></td>
					</tr>
					<tr>
						<td>Rute</td>
						<td><?php echo htmlspecialchars($pemesanan['asal_stasiun']); ?> -
							<?php echo htmlspecialchars($pemesanan['tujuan_stasiun']); ?></td>
					</tr>
					<tr>
						<td>Tanggal</td>
						<td><?php echo htmlspecialchars($pemesanan['tanggal']); ?></td>
					</tr>
					<tr>
						<td>Jumlah Penumpang</td>
						<td><?php echo htmlspecialchars($pemesanan['jumlah_penumpang']); ?></td>
					</tr>
					<tr>
						<td>Status Bayar</td>
						<td>
							<?php if ($pemesanan['status_bayar'] == 'Lunas'): ?>
							<span class="badge badge-success">Lunas</span>
							<?php else: ?>
							<span class="badge badge-warning">Belum Bayar</span>
							<?php endif; ?>
						</td>
					</tr>
					<tr class="table-info">
						<td>Total yang Harus Dibayar</td>
						<td><strong>Rp <?php echo number_format($pemesanan['total_bayar'], 0, ',', '.'); ?></strong>
						</td>
					</tr>
				</table>

				<hr>

				<?php if ($pemesanan['status_bayar'] != 'Lunas'): ?>
				<?php echo form_open('pemesanan/proses_bayar'); ?>
				<input type="hidden" name="id_pesan" value="<?php echo htmlspecialchars($pemesanan['id_pesan']); ?>">
				<div class="form-group">
					<label for="jumlah_bayar">Masukkan Jumlah Pembayaran</label>
					<input type="number" class="form-control" name="jumlah_bayar" id="jumlah_bayar" required>
				</div>
				<button type="submit" class="btn btn-primary">Bayar Sekarang</button>
				<?php echo form_close(); ?>
				<?php endif; ?>

			</div>
		</div>
		<div class="text-center my-4">
			<a href="<?php echo site_url('jadwal');?>" class="btn btn-secondary">Kembali ke Jadwal</a>
		</div>
	</div>
</body>
</html>