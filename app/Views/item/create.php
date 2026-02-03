<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Tambah item</h4>
        </div>
        <div class="card-body">

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('item/store') ?>" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nama item</label>
                    <input type="text" name="nama_item" class="form-control" required>
                </div>





                <div class="mb-3">
                    <label class="form-label">jenis item</label>
                    <select name="jenis_item" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="A">jenis A</option>
                        <option value="B">jenis B</option>
                        <option value="C">jenis C</option>
                        <option value="D">jenis D</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">detail_item</label>
                    <input type="text" name="detail_item" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto </label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak upload foto</small>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>


            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>