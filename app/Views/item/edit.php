<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    /* === BLACKHOLE BACKGROUND === */
    body {
        background: radial-gradient(circle at center, #000814, #000010);
        font-family: 'Poppins', sans-serif;
        color: #cfd8dc;
        overflow-x: hidden;
        position: relative;
    }

    .blackhole {
        position: fixed;
        top: 50%;
        left: 50%;
        width: 500px;
        height: 500px;
        transform: translate(-50%, -50%);
        border-radius: 50%;
        background: radial-gradient(circle, rgba(0, 0, 0, 0.9) 35%, rgba(0, 0, 0, 0.6) 55%, rgba(0, 100, 255, 0.3) 75%, transparent 100%);
        box-shadow: 0 0 60px 10px rgba(0, 120, 255, 0.3);
        animation: spin 15s linear infinite;
        filter: blur(2px);
        z-index: 0;
    }

    @keyframes spin {
        from {
            transform: translate(-50%, -50%) rotate(0deg);
        }

        to {
            transform: translate(-50%, -50%) rotate(360deg);
        }
    }

    /* Orbiting particles */
    .particle {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: rgba(0, 200, 255, 0.8);
        box-shadow: 0 0 8px rgba(0, 200, 255, 0.8);
        animation: orbit 6s linear infinite;
        transform-origin: 250px center;
        z-index: 1;
    }

    @keyframes orbit {
        from {
            transform: rotate(0deg) translateX(250px) rotate(0deg);
        }

        to {
            transform: rotate(360deg) translateX(250px) rotate(-360deg);
        }
    }

    /* === EDIT FORM CONTAINER === */
    .edit-container {
        position: relative;
        z-index: 2;
        margin: 5% auto;
        width: 600px;
        background-color: rgba(10, 15, 30, 0.9);
        border: 1px solid rgba(0, 132, 255, 0.3);
        box-shadow: 0 0 30px rgba(0, 132, 255, 0.4);
        border-radius: 20px;
        padding: 40px;
        backdrop-filter: blur(12px);
        animation: fadeIn 1s ease-out;
    }

    .edit-container h4 {
        color: #00aaff;
        text-align: center;
        text-shadow: 0 0 12px #00aaff;
        margin-bottom: 25px;
    }

    label {
        color: #a0b0c0;
        font-weight: 500;
    }

    input,
    select {
        background-color: #121826;
        border: 1px solid #0d47a1;
        color: #fff;
        border-radius: 8px;
        padding: 10px;
        width: 100%;
        margin-bottom: 15px;
        transition: 0.3s;
        box-shadow: 0 0 6px rgba(0, 132, 255, 0.2);
    }

    input:focus,
    select:focus {
        outline: none;
        border-color: #00aaff;
        box-shadow: 0 0 10px #00aaff, 0 0 20px rgba(0, 132, 255, 0.3);
    }

    input::placeholder {
        color: #6c7a8c;
    }

    .btn {
        display: inline-block;
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-success {
        background: linear-gradient(90deg, #007bff, #00c6ff);
        color: #fff;
        box-shadow: 0 0 10px #007bff;
    }

    .btn-success:hover {
        box-shadow: 0 0 25px #00c6ff;
        transform: scale(1.05);
    }

    .btn-secondary {
        background: linear-gradient(90deg, #555, #777);
        color: #fff;
        margin-left: 10px;
    }

    .btn-secondary:hover {
        box-shadow: 0 0 15px rgba(200, 200, 200, 0.4);
        transform: scale(1.05);
    }

    .rounded {
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 132, 255, 0.4);
        margin-top: 10px;
    }

    .text-muted {
        color: #9aa;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- === BLACKHOLE BACKGROUND === -->
<div class="blackhole" id="blackhole"></div>

<div class="edit-container">
    <h4>Edit item</h4>

    <form action="<?= base_url('items/update/' . $item['id_item']) ?>" method="post" enctype="multipart/form-data">

        <label>Nama Item</label>
        <input type="text" name="nama_item" value="<?= $item['nama_item'] ?>" required>

        <label>item name</label>
        <input type="text" name="nama_item" value="<?= $item['nama_item'] ?>" required>

        <label>Password (kosongkan jika tidak diubah)</label>
        <input type="password" name="password">

        <label>Detail Item</label>
        <select name="detail_item">
            <option value="admin" <?= $item['detail_item'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="item" <?= $item['detail_item'] == 'item' ? 'selected' : '' ?>>item</option>
        </select>

        <label>Foto</label>
        <input type="file" name="foto">
        <p class="text-muted">Foto sekarang:</p>

        <?php if ($item['foto']): ?>
            <img src="<?= base_url('uploads/item/' . $item['foto']) ?>" width="80" class="rounded">
        <?php else: ?>
            <span>-</span>
        <?php endif; ?>

        <div style="margin-top:20px;">
            <button type="submit" class="btn btn-success">Update</button>
            <a href="<?= base_url('/item') ?>" class="btn btn-secondary">Kembali</a>
        </div>

    </form>
</div>

<script>
    // Membuat partikel orbiting
    const blackhole = document.getElementById('blackhole');

    function createOrbitingParticles(count = 15) {
        for (let i = 0; i < count; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            const size = Math.random() * 5 + 2;
            const duration = 5 + Math.random() * 6;
            const delay = Math.random() * 5;
            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            particle.style.animationDuration = `${duration}s`;
            particle.style.animationDelay = `${delay}s`;
            blackhole.appendChild(particle);
        }
    }
    createOrbitingParticles(20);
</script>

<?= $this->endSection() ?>