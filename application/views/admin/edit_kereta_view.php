<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kereta</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header text-center">
                <h1>Edit Kereta</h1>
            </div>
            <div class="card-body">

                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <?php echo form_open('admin/update_kereta'); ?>
                <input type="hidden" name="id_kereta" value="<?php echo htmlspecialchars($kereta['id_kereta']); ?>">
                <div class="form-group">
                    <label for="nama_kereta">Nama Kereta</label>
                    <input type="text" class="form-control" name="nama_kereta"
                           value="<?php echo set_value('nama_kereta', $kereta['nama_kereta']); ?>" required>
                    <?php echo form_error('nama_kereta', '<div class="text-danger small mt-1">', '</div>'); ?>
                </div>

                <div class="form-group">
                    <label for="jumlah_gerbong">Jumlah Gerbong</label>
                    <input type="number" class="form-control" name="jumlah_gerbong"
                           value="<?php echo set_value('jumlah_gerbong', $kereta['jumlah_gerbong']); ?>" min="1" required>
                    <?php echo form_error('jumlah_gerbong', '<div class="text-danger small mt-1">', '</div>'); ?>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?php echo site_url('admin/kereta'); ?>" class="btn btn-secondary">Batal</a>

                <?php echo form_close(); ?>

            </div>
        </div>
    </div>

</body>
</html>