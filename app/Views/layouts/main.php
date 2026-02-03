<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>inumakiApp</title>

    <!-- Bootstrap Lokal -->
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/bootstrap-icons-1.13.1/bootstrap-icons.css') ?>" rel="stylesheet">

    <style>
        /* === GLOBAL DARK GLOW THEME === */
        body {
            font-family: "Poppins", "SF Pro", "Helvetica Neue", Helvetica, Arial, sans-serif;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            margin: 0;
            background-color: #0a0f1c;
            color: #d1e0ff;
        }

        /* Glow Background */
        body::before {
            content: "";
            position: fixed;
            width: 500px;
            height: 500px;
            top: 20%;
            left: 50%;
            transform: translateX(-50%);
            background: radial-gradient(circle, rgba(0, 132, 255, 0.25), transparent 70%);
            filter: blur(100px);
            z-index: 0;
        }

        /* === SIDEBAR === */
        .sidebar {
            width: 220px;
            background-color: rgba(15, 20, 40, 0.9);
            border-right: 1px solid rgba(0, 132, 255, 0.3);
            box-shadow: 0 0 25px rgba(0, 132, 255, 0.3);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 25px 10px;
            position: relative;
            z-index: 2;
            backdrop-filter: blur(8px);
        }

        .sidebar h2 {
            color: #00aaff;
            font-size: 20px;
            margin-bottom: 30px;
            text-shadow: 0 0 10px #00aaff;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            width: 100%;
            color: #a0b0c0;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }

        .sidebar a i {
            font-size: 18px;
            margin-right: 10px;
            color: #00aaff;
            transition: transform 0.3s ease;
        }

        .sidebar a:hover {
            background: rgba(0, 132, 255, 0.15);
            color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 132, 255, 0.3);
        }

        .sidebar a:hover i {
            transform: scale(1.2);
            color: #33bbff;
        }

        /* === MAIN CONTENT === */
        .content {
            flex-grow: 1;
            position: relative;
            z-index: 1;
            padding: 30px;
            background-color: rgba(10, 15, 25, 0.85);
            backdrop-filter: blur(6px);
            min-height: 100vh;
            overflow-y: auto;
            box-shadow: inset 0 0 20px rgba(0, 132, 255, 0.1);
        }

        .content h1,
        .content h2 {
            color: #00aaff;
            text-shadow: 0 0 10px #00aaff;
        }

        /* === CARD STYLE (Opsional, agar konten konsisten glow) === */
        .card-glow {
            background: rgba(20, 25, 40, 0.8);
            border: 1px solid rgba(0, 132, 255, 0.3);
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 132, 255, 0.2);
            padding: 20px;
            color: #dbe8ff;
            transition: all 0.3s ease;
        }

        .card-glow:hover {
            box-shadow: 0 0 30px rgba(0, 200, 255, 0.4);
            transform: translateY(-2px);
        }

        /* === SCROLLBAR STYLE === */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(15, 20, 30, 0.6);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(#007bff, #00c6ff);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(#00c6ff, #33ddff);
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <h2><i class="bi bi-lightning-charge-fill"></i> inumaki</h2>
        <?php include(APPPATH . 'Views/layouts/menu.php'); ?>
    </div>

    <!-- Konten Utama -->
    <div class="content">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
</body>

</html>