<!-- app/Views/users/create.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>

    <!-- Bootstrap Lokal -->
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/bootstrap-icons-1.13.1/bootstrap-icons.css') ?>" rel="stylesheet">

    <style>
        /* === DARK THEME + BLUE GLOW === */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0d1117;
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .card {
            background-color: #161b22;
            border: 1px solid #0d6efd;
            box-shadow: 0 0 25px rgba(0, 123, 255, 0.3);
            border-radius: 15px;
            padding: 30px 40px;
            width: 420px;
            position: relative;
            z-index: 1;
        }

        .card-header {
            text-align: center;
            background: linear-gradient(90deg, #007bff, #00bfff);
            color: white;
            font-weight: bold;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 150, 255, 0.5);
        }

        label {
            color: #9db3c8;
            font-weight: 500;
        }

        .form-control {
            background-color: #0d1117;
            border: 1px solid #0d6efd;
            color: white;
            border-radius: 8px;
            transition: 0.3s;
        }

        .form-control:focus {
            background-color: #111827;
            box-shadow: 0 0 12px #0d6efd;
            border-color: #1e90ff;
        }

        .form-control::placeholder {
            color: #708090;
        }

        .password-container {
            position: relative;
        }

        .password-container i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #00bfff;
        }

        .btn-primary {
            background: linear-gradient(90deg, #007bff, #00bfff);
            border: none;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 0 20px rgba(0, 150, 255, 0.4);
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            box-shadow: 0 0 30px rgba(0, 200, 255, 0.7);
            transform: scale(1.03);
        }

        .btn-secondary {
            background: transparent;
            border: 1px solid #00bfff;
            color: #00bfff;
            font-weight: 500;
            transition: 0.3s;
            border-radius: 8px;
        }

        .btn-secondary:hover {
            background-color: #00bfff;
            color: white;
            box-shadow: 0 0 25px #00bfff;
        }

        .alert {
            color: #ff6b6b;
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid rgba(255, 0, 0, 0.3);
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="card">
        <div class="card-header mb-3">
            <h4 class="mb-0"><i class="bi bi-person-plus"></i> Tambah User</h4>
        </div>
        <div class="card-body">

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('users/store') ?>" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>

                <div class="mb-3 password-container">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan password" required>
                    <i class="bi bi-eye" id="togglePassword"></i>
                </div>

                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Foto Profil</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak upload foto</small>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-2">Simpan</button>
                <a href="<?= base_url('login') ?>" class="btn btn-secondary w-100 mt-2">Sudah Punya Akun</a>
            </form>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <script>
        // Tombol lihat password
        const togglePassword = document.querySelector('#togglePassword');
        const passwordField = document.querySelector('#password');

        togglePassword.addEventListener('click', function() {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);

            // Ganti ikon
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>

</body>

</html>