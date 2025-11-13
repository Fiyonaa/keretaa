<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard | Pemesanan Tiket</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
	<nav class="navbar navbar-expand-lg navbar-light bg-light">
		<a class="navbar-brand" href="#">
			Selamat Datang, <?php echo htmlspecialchars($this->session->userdata('nama')); ?>
		</a>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
			aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse" id="navbarNav">
			<ul class="navbar-nav ml-auto">
				<li class="nav-item">
					<a class="nav-link" href="<?php echo site_url('auth/logout'); ?>">Logout</a>
				</li>
			</ul>
		</div>
	</nav>

	<div class="container mt-4">
		<div class="jumbotron">
			<h1 class="display-4">Aplikasi Pemesanan Tiket Kereta Api</h1>
			<p class="lead">Pesan tiket kereta api dengan mudah dan tepat</p>
			<hr class="my-4">
			<h3 class="mt-3"> Cari Tiket Kereta</h3>

			<?php echo form_open('jadwal/cari'); ?>
			<div class="from-row"></div>
			<div class="form-group col-md-4">
				<label for="asal_stasiun">Stasiun Asal</label>
				<select id="asal_stasiun" name="asal_stasiun" class="form-control" required>
					<option value="">-- Pilih Stasiun --</option>
					<?php foreach ($stasiun_list as $stasiun): ?>
					<option value="<?php echo htmlspecialchars($stasiun['nama_stasiun']); ?>"
						<?php echo (isset($selected_asal) && $selected_asal == $stasiun['nama_stasiun']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($stasiun['nama_stasiun']); ?>
					</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="form-group col-md-4">
				<label for="tujuan_stasiun">Stasiun Tujuan</label>
				<select id="tujuan_stasiun" name="tujuan_stasiun" class="form-control" required>
					<option value="">-- Pilih Stasiun --</option>
					<?php foreach ($stasiun_list as $stasiun): ?>
					<option value="<?php echo htmlspecialchars($stasiun['nama_stasiun']); ?>"
						<?php echo (isset($selected_tujuan) && $selected_tujuan == $stasiun['nama_stasiun']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($stasiun['nama_stasiun']); ?>
					</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="form-group col-md-4">
				<label for="tanggal">Tanggal Berangkat</label>
				<input type="date" class="form-control" name="tanggal" id="tanggal" required
					value="<?php echo isset($selected_tanggal) ? htmlspecialchars($selected_tanggal) : ''; ?>">
			</div>
		</div>
		<button type="submit" class="btn btn-primary btn-lg mt-3">Pesan & Cari Tiket</button>
		<?php echo form_close(); ?>
	</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/popper.js@2.5.4/dist/umd/popper.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
