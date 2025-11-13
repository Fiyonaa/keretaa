<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Jadwal Kereta</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">Selamat Datang, </a>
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

<div class="container mt-5">
    <div class="card">
        <div class="card-header text-center">
            <h3>Cari Jadwal Kereta</h3>
        </div>
        <div class="card-body">
            <?php echo form_open('jadwal/cari'); ?>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" required
                        value="<?php echo isset($selected_tanggal) ? htmlspecialchars($selected_tanggal) : ''; ?>">
                </div>

                <div class="form-group col-md-4">
                    <label for="asal">Stasiun Asal</label>
                    <select id="asal" name="asal" class="form-control" required>
                        <option value="">-- Pilih Stasiun --</option>
                        <?php foreach ($stasiun_list as $stasiun): ?>
                            <option value="<?php echo htmlspecialchars($stasiun['nama_stasiun']); ?>">
                                <?php echo (isset($selected_asal) && $selected_asal == $stasiun['nama_stasiun']) ? 'selected' : ''; ?> 
                                <?php echo htmlspecialchars($stasiun['nama_stasiun']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div> 

                <div class="form-group col-md-4">
                    <label for="tujuan">Stasiun Tujuan</label>
                    <select id="tujuan" name="tujuan" class="form-control" required>
                        <option value="">-- Pilih Stasiun --</option>
                        <?php foreach ($stasiun_list as $stasiun): ?>
                            <option value="<?php echo htmlspecialchars($stasiun['nama_stasiun']); ?>">
                                <?php echo (isset($selected_tujuan) && $selected_tujuan == $stasiun['nama_stasiun']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($stasiun['nama_stasiun']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Cari Jadwal</button>
            <?php echo form_close(); ?>
        </div>
    </div>

    <hr>
 
    <?php if (isset($jadwal) && !empty($jadwal)): ?>
        <h4 class="mt-4 text-center">Hasil Pencarian</h4>
        <table class="table table-bordered table-hover mt-3">
            <thead class="thead-dark">
                <tr>
                    <th>Nama Kereta</th>
                    <th>Keberangkatan</th>
                    <th>Kedatangan</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal as $j): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($j['nama_kereta']); ?></td>
                        <td><?php echo date('H:i', strtotime($j['keberangkatan'])); ?></td>
                        <td><?php echo date('H:i', strtotime($j['kedatangan'])); ?></td>
                        <td><?php echo 'Rp ' . number_format($j['harga'], 0, ',', '.'); ?></td>
                        <td><a href="<?php echo base_url('index.php/Pemesanan/pesan/' . $j['id_jadwal']); ?>" class="btn btn-success btn-sm">Pesan</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
