<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header text-center">
                <h3>Edit Jadwal</h3>
            </div>
            <div class="card-body">

                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <?php echo form_open('admin/update_jadwal'); ?>
                    <input type="hidden" name="id_jadwal" value="<?php echo htmlspecialchars($jadwal['id_jadwal']); ?>">
                    <div class="form-group">
                        <label for="id_kereta">Nama Kereta</label>
                        <select class="form-control" id="id_kereta" name="id_kereta" required>
                            <option value="">Pilih Kereta</option>
                            <?php foreach ($kereta_list as $kereta): ?>
                            <option value="<?php echo $kereta['id_kereta']; ?>" <?php echo ($kereta['id_kereta'] == $jadwal['id_kereta']) ? 'selected' : ''; ?>>
                                <?php echo $kereta['nama_kereta']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php echo form_error('id_kereta', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>

                    <div class="form-group">
                        <label for="asal_stasiun">Stasiun Asal</label>
                        <input type="text" class="form-control" name="asal_stasiun"
                               value="<?php echo set_value('asal_stasiun', $jadwal['asal_stasiun']); ?>" required>
                        <?php echo form_error('asal_stasiun', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>

                    <div class="form-group">
                        <label for="tujuan_stasiun">Stasiun Tujuan</label>
                        <input type="text" class="form-control" name="tujuan_stasiun"
                               value="<?php echo set_value('tujuan_stasiun', $jadwal['tujuan_stasiun']); ?>" required>
                        <?php echo form_error('tujuan_stasiun', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>

                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal"
                               value="<?php echo set_value('tanggal', $jadwal['tanggal']); ?>" required>
                        <?php echo form_error('tanggal', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>

                    <div class="form-group">
                        <label for="keberangkatan">Jam Keberangkatan</label>
                        <input type="time" class="form-control" name="keberangkatan"
                               value="<?php echo set_value('keberangkatan', date_format(date_create($jadwal['keberangkatan']), 'H:i')); ?>" required>
                        <?php echo form_error('keberangkatan', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>

                    <div class="form-group">
                        <label for="kedatangan">Jam Kedatangan</label>
                        <input type="time" class="form-control" name="kedatangan"
                               value="<?php echo set_value('kedatangan', date_format(date_create($jadwal['kedatangan']), 'H:i')); ?>" required>
                        <?php echo form_error('kedatangan', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" class="form-control" name="harga"
                               value="<?php echo set_value('harga', $jadwal['harga']); ?>" min="0" required>
                        <?php echo form_error('harga', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?php echo site_url('admin/jadwal'); ?>" class="btn btn-secondary">Batal</a>

                <?php echo form_close(); ?>

            </div>
        </div>
    </div>

</body>
</html>