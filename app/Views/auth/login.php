<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Particle Blue White</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #000814;
            color: #e8f1ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
            position: relative;
        }

        /* === PARTICLE BACKGROUND === */
        .particle {
            position: absolute;
            background: radial-gradient(circle, #ffffff, #9ddcff);
            border-radius: 50%;
            opacity: 0.8;
            pointer-events: none;
            animation: float linear infinite;
            filter: drop-shadow(0 0 8px #9ddcff);
        }

        @keyframes float {
            0% {
                transform: translateY(0px) translateX(0px);
                opacity: 0.4;
            }

            50% {
                transform: translateY(-80px) translateX(30px);
                opacity: 1;
            }

            100% {
                transform: translateY(-160px) translateX(-20px);
                opacity: 0;
            }
        }

        /* LOGIN CARD */
        .login-container {
            position: relative;
            z-index: 2;
            background-color: rgba(15, 25, 45, 0.85);
            border: 1px solid rgba(150, 200, 255, 0.35);
            box-shadow: 0 0 25px rgba(150, 200, 255, 0.3);
            border-radius: 15px;
            padding: 40px 30px;
            width: 360px;
            max-width: calc(100% - 40px);
            text-align: center;
            backdrop-filter: blur(12px);
            animation: fadeIn 1s ease-out;
        }

        h1 {
            color: #b8dfff;
            margin-bottom: 20px;
            text-shadow: 0 0 12px #cce6ff;
            letter-spacing: 1px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        label {
            text-align: left;
            font-weight: 500;
            color: #c7d8ff;
            font-size: 14px;
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 42px 10px 12px;
            border-radius: 8px;
            border: 1px solid #4f81ff;
            background-color: #0f1b33;
            color: #ffffff;
            transition: all 0.3s ease;
            font-size: 14px;
            box-shadow: 0 0 6px rgba(140, 190, 255, 0.25);
        }

        input:focus {
            outline: none;
            border-color: #8ac7ff;
            box-shadow: 0 0 10px #8ac7ff;
        }

        .toggle-eye {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #c4e3ff;
            font-size: 18px;
            padding: 6px;
            background: transparent;
            border: none;
        }

        .btn-primary {
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #5fa8ff, #b0dbff);
            color: #001;
            font-weight: 700;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 0 10px #8ccaff;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 22px #b5e1ff;
        }

        .register-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 25px;
            border-radius: 8px;
            background: linear-gradient(90deg, #70b7ff, #c5e8ff);
            color: #001;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            box-shadow: 0 0 15px rgba(150, 210, 255, 0.4);
            transition: all 0.3s ease;
        }

        .register-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(200, 230, 255, 0.7);
        }

        .alert {
            color: #ff6b6b;
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid rgba(255, 0, 0, 0.3);
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 15px;
            text-shadow: 0 0 6px rgba(255, 80, 80, 0.5);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <!-- Floating Particles -->
    <script>
        function spawnParticles(amount = 60) {
            for (let i = 0; i < amount; i++) {
                const p = document.createElement('div');
                p.className = 'particle';

                const size = Math.random() * 5 + 3;
                const left = Math.random() * 100;
                const duration = Math.random() * 8 + 4;
                const delay = Math.random() * 5;

                p.style.width = size + 'px';
                p.style.height = size + 'px';
                p.style.left = left + 'vw';
                p.style.bottom = '-20px';
                p.style.animationDuration = duration + 's';
                p.style.animationDelay = delay + 's';

                document.body.appendChild(p);
            }
        }

        spawnParticles();
    </script>

    <div class="login-container">
        <h1>Login</h1>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="alert"><?= session()->getFlashdata('error') ?></p>
        <?php endif; ?>

        <form action="<?= base_url('/proses-login') ?>" method="post">
            <?= csrf_field() ?>

            <label for="username">Username</label>
            <input id="username" type="text" name="username" placeholder="Username" required />

            <label for="password">Password</label>
            <div class="password-wrapper">
                <input id="password" type="password" name="password" placeholder="Password" required />
                <button type="button" class="toggle-eye" id="toggleEye">👁️</button>
            </div>

            <button type="submit" class="btn-primary">Sign In</button>
        </form>

        <a href="<?= base_url('users/create') ?>" class="register-btn">Daftar Baru</a>
    </div>

    <script>
        // Toggle Password
        const toggleEye = document.getElementById('toggleEye');
        const passwordField = document.getElementById('password');
        toggleEye.addEventListener('click', () => {
            const show = passwordField.type === 'password';
            passwordField.type = show ? 'text' : 'password';
            toggleEye.textContent = show ? '🙈' : '👁️';
        });
    </script>

</body>

</html>