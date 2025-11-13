<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Pemesanan Tiket Leki</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f9fa;
        }
        .register-container {
            max-width: 500px;
            margin-top: 50px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="register-container">
                    <h3 class="text-center mb-4">Daftar Akun!!!</h3>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                            <?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php echo form_open('auth/process_register'); ?>
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama" id="nama"
                                   value="<?php echo set_value('nama'); ?>" required>
                            <?php echo form_error('nama', '<div class="text-danger small mt-1">', '</div>'); ?>
                        </div>

                        <div class="form-group">
                            <label for="nik">NIK</label>
                            <input type="text" class="form-control" name="nik" id="nik"
                                   value="<?php echo set_value('nik'); ?>" required>
                            <?php echo form_error('nik', '<div class="text-danger small mt-1">', '</div>'); ?>
                        </div>

                        <div class="form-group">
                            <label for="telp">Nomor Telepon</label>
                            <input type="text" class="form-control" name="telp" id="telp"
                                   value="<?php echo set_value('telp'); ?>" required>
                            <?php echo form_error('telp', '<div class="text-danger small mt-1">', '</div>'); ?>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" name="password" id="password" required>
                            <?php echo form_error('password', '<div class="text-danger small mt-1">', '</div>'); ?>
                        </div>

                        <div class="form-group">
                            <label for="passconf">Konfirmasi Password</label>
                            <input type="password" class="form-control" name="passconf" id="passconf" required>
                            <?php echo form_error('passconf', '<div class="text-danger small mt-1">', '</div>'); ?>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
                    <?php echo  form_close(); ?>

                    <div class="text-center mt-3">
                        <p>Sudah punya akun?
                            <a href="<?php echo site_url('auth/login'); ?>">Login disini!!!</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
