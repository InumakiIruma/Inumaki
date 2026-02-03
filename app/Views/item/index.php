<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    /* === Tema Futuristik Dark Blue === */
    body {
        background: radial-gradient(circle at top, #00122e, #000814);
        font-family: 'Poppins', sans-serif;
        color: #fff;
    }

    /* Container utama */
    .container {
        background: rgba(10, 15, 30, 0.9);
        border: 1px solid rgba(0, 132, 255, 0.3);
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(0, 132, 255, 0.4);
        padding: 25px 35px;
        animation: fadeIn 1s ease-out;
    }

    /* Judul */
    h3 {
        color: #00aaff;
        text-shadow: 0 0 12px #00aaff;
        font-weight: 700;
    }

    /* Table */
    .table {
        color: #ffffff;
        border-collapse: collapse;
        background-color: rgba(5, 10, 25, 0.85);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 0 20px rgba(0, 132, 255, 0.25);
    }

    .table thead {
        background: linear-gradient(90deg, #0044aa, #007bff);
        color: #ffffff;
        text-shadow: 0 0 6px rgba(255, 255, 255, 0.7);
    }

    .table th,
    .table td {
        border: 1px solid rgba(0, 132, 255, 0.25);
        padding: 12px;
        text-align: center;
        color: #ffffff;
        /* Tulisan isi tabel jadi putih cerah */
    }

    .table tbody tr:hover {
        background-color: rgba(0, 100, 255, 0.25);
        box-shadow: 0 0 15px rgba(0, 132, 255, 0.4);
        color: #fff;
    }

    .text-muted {
        color: #ccc !important;
        /* Teks yang sebelumnya redup sekarang abu terang */
    }

    /* Tombol */
    .btn-warning {
        background: linear-gradient(90deg, #ffc107, #ffb300);
        border: none;
        color: #111;
        font-weight: 600;
        box-shadow: 0 0 10px rgba(255, 193, 7, 0.7);
        transition: 0.3s ease;
    }

    .btn-warning:hover {
        box-shadow: 0 0 25px rgba(255, 200, 0, 1);
        transform: scale(1.05);
    }

    .btn-danger {
        background: linear-gradient(90deg, #ff0044, #ff3366);
        border: none;
        font-weight: 600;
        color: #fff;
        box-shadow: 0 0 10px rgba(255, 0, 80, 0.7);
        transition: 0.3s ease;
    }

    .btn-danger:hover {
        box-shadow: 0 0 25px rgba(255, 80, 100, 1);
        transform: scale(1.05);
    }

    /* Efek animasi masuk */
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

<div class="container mt-5">

    <h3 class="mb-4">Data item</h3>
    <a href="<?= base_url('item/create') ?>" class="register-btn">Tambah item baru

    </a>
    <br>
    <br>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr class="text-center">
                <th width="50">No</th>
                <th>Nama Item</th>
                <th>Jenis Item</th>
                <th>Detail Item</th>
                <th>Foto</th>
                <?php if (session()->get('role') == 'admin') : ?>
                    <th width="150">Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($item)): ?>
                <?php $no = 1;
                foreach ($item as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($u['nama_item']) ?></td>
                        <td><?= esc($u['jenis_item']) ?></td>
                        <td><?= esc($u['detail_item']) ?></td>
                        <td>
                            <?php if ($u['foto']): ?>
                                <img src="<?= base_url('uploads/item/' . $u['foto']) ?>" width="60" class="rounded">
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <?php if (session()->get('role') == 'admin') : ?>
                            <td>
                                <a href="<?= base_url('item/edit/' . $u['id_item']) ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <a href="<?= base_url('item/delete/' . $u['id_item']) ?>"
                                    onclick="return confirm('Hapus item ini?')"
                                    class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data item</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?= $this->endSection() ?>