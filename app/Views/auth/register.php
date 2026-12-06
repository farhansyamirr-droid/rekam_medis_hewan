<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Pemilik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h4>Registrasi Pemilik</h4>
                </div>
                <div class="card-body">

                    <form action="<?= base_url('/register/save') ?>" method="post">
                        
                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <input type="text" name="alamat" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>No Telepon</label>
                            <input type="text" name="no_telp" class="form-control">
                        </div>

                        <button class="btn btn-success w-100">Register</button>

                        <p class="text-center mt-3">
                            Sudah punya akun? 
                            <a href="<?= base_url('/') ?>">Login</a>
                        </p>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
