<?= view('templates/head', ['title' => $title]) ?>
<?= view('templates/side_nav') ?>

<h3 class="mb-4">Tambah Artikel</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <?php if (isset($validation)) : ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($validation->getErrors() as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/artikel/simpan') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input type="text" name="judul" class="form-control" value="<?= esc(old('judul') ?? '') ?>" placeholder="Masukkan judul artikel">
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>
                <textarea name="isi" rows="6" class="form-control" placeholder="Tulis isi artikel..."><?= esc(old('isi') ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="draft" <?= old('status') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="publish" <?= old('status') === 'publish' ? 'selected' : '' ?>>Publish</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= base_url('admin/artikel') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?= view('templates/footer') ?>
