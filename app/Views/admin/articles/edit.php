<?= view('templates/head', ['title' => $title]) ?>
<?= view('templates/side_nav') ?>

<h3 class="mb-4">Edit Artikel</h3>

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

        <form action="<?= base_url('admin/artikel/update/' . $article['id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input type="text" name="judul" class="form-control" value="<?= esc(old('judul') ?? $article['judul']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>
                <textarea name="isi" rows="6" class="form-control"><?= esc(old('isi') ?? $article['isi']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <?php $statusVal = old('status') ?? $article['status']; ?>
                <select name="status" class="form-select">
                    <option value="draft" <?= $statusVal === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="publish" <?= $statusVal === 'publish' ? 'selected' : '' ?>>Publish</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
            <a href="<?= base_url('admin/artikel') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?= view('templates/footer') ?>
