<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Formulir Pesanan Tiket</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
	<div class="container mt-5">
		<div class="card">
			<div class="card-header text-center">
				<h4>Formulir Pesanan Tiket</h4>
			</div>
			<div class="card-body">
				<h5>Detail Jadwal</h5>
				<table class="table table-bordered">
					<tr>
						<th>Nama Kereta</th>
						<td><?php echo htmlspecialchars((string) $jadwal['nama_kereta']); ?></td>
					</tr>
					<tr>
						<th>Rute</th>
						<td><?php echo htmlspecialchars((string) $jadwal['asal_stasiun']); ?> -
							<?php echo htmlspecialchars((string) $jadwal['tujuan_stasiun']); ?></td>
					</tr>
					<tr>
						<th>Tanggal</th>
						<td><?php echo htmlspecialchars((string) $jadwal['tanggal']); ?></td>
					</tr>
					<tr>
						<th>Keberangkatan</th>
						<td><?php echo date('H:i', strtotime( $jadwal['keberangkatan'])); ?></td>
					</tr>
					<tr>
						<th>Kedatangan</th>
						<td><?php echo date('H:i', strtotime( $jadwal['kedatangan'])); ?></td>
					</tr>
					<tr>
						<th>Harga Tiket</th>
						<td><?php echo number_format((int) $jadwal['harga'], 0, '', '.'); ?></td>
					</tr>
				</table>

				<h5 class="mt-4">Form Pemesanan</h5>
				<?php echo form_open('pemesanan/proses_pesan'); ?>
				<input type="hidden" name="id_jadwal"
					value="<?php echo htmlspecialchars((string) $jadwal['id_jadwal']); ?>">

				<div class="form-group">
					<label for="jumlah_penumpang">Jumlah Penumpang</label>
					<input type="number" class="form-control" name="jumlah_penumpang" id="jumlah_penumpang" min="1"
						required>
				</div>

				<div class="form-group">
					<label for="id_gerbong">Pilih Gerbong</label>
					<select name="id_gerbong" id="id_gerbong" class="form-control" required>
						<option value="">-- Pilih Gerbong --</option>
						<?php if (!empty($gerbong_list)): ?>
						<?php foreach ($gerbong_list as $gerbong): ?>
						<option value="<?php echo $gerbong['id_gerbong']; ?>">
							Gerbong <?php echo htmlspecialchars((string) $gerbong['no_gerbong']); ?>
							(Kursi: <?php echo htmlspecialchars((string) $gerbong['jumlah_kursi']); ?>)
						</option>
						<?php endforeach; ?>
						<?php else: ?>
						<option value="" disabled>Tidak ada gerbong tersedia untuk kereta ini.</option>
						<?php endif; ?>
					</select>
				</div>

				<h5 class="mt-4">Data Penumpang (untuk validasi tiket)</h5>
				<div class="form-group">
					<label for="nama_penumpang">Nama Lengkap</label>
					<input type="text" class="form-control" name="nama_penumpang" id="nama_penumpang" required>
				</div>

				<div class="form-group">
					<label for="nik_penumpang">NIK (Nomor Induk Kependudukan)</label>
					<input type="text" class="form-control" name="nik_penumpang" id="nik_penumpang" required>
				</div>

				<button type="submit" class="btn btn-success btn-block">Pesan Tiket</button>

				<?php echo form_close(); ?>
			</div>

		</div>

		<div class="text-center mt-4">
			<a href="<?php echo base_url('jadwal'); ?>" class="btn btn-secondary">Kembali</a>
		</div>
	</div>
	</div>
</body>

</html>
