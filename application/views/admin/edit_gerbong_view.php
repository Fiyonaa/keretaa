<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Gerbong</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-white" style="background-color: #343a40;">
                        <h4 class="mb-0">Edit Gerbong</h4>
                    </div>
                    <div class="card-body">

                        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                        <?php echo form_open('admin/update_gerbong'); ?>

                            <input type="hidden" name="id_gerbong" value="<?php echo htmlspecialchars($gerbong['id_gerbong']); ?>">

                            <div class="form-group">
                                <label for="id_kereta">Nama Kereta</label>
                                <select class="form-control" id="id_kereta" name="id_kereta" required>
                                    <option value="">Pilih Kereta</option>
                                    <?php foreach ($kereta_list as $kereta): ?>
                                    <option value="<?php echo $kereta['id_kereta']; ?>" <?php echo ($kereta['id_kereta'] == $gerbong['id_kereta']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kereta['nama_kereta']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="no_gerbong">Nomor Gerbong</label>
                                <input type="text" name="no_gerbong" id="no_gerbong" class="form-control" value="<?php echo htmlspecialchars($gerbong['no_gerbong']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="jumlah_kursi">Jumlah Kursi</label>
                                <input type="number" name="jumlah_kursi" id="jumlah_kursi" class="form-control" value="<?php echo htmlspecialchars($gerbong['jumlah_kursi']); ?>" required min="1">
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="<?php echo site_url('admin/manajemen_gerbong'); ?>" class="btn btn-secondary">Batal</a>

                        <?php echo form_close(); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>