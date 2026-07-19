<?= view('templates/head', ['title' => $title]) ?>
<?= view('templates/side_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="m-0">Daftar Artikel</h3>
    <a href="<?= base_url('admin/artikel/tambah') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Artikel
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($articles)) : ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada artikel.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($articles as $i => $article) : ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($article['judul']) ?></td>
                            <td>
                                <?php if ($article['status'] === 'publish') : ?>
                                    <span class="badge bg-success">Publish</span>
                                <?php else : ?>
                                    <span class="badge bg-secondary">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($article['created_at']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('admin/artikel/edit/' . $article['id']) ?>" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="#" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete('delete-form-<?= $article['id'] ?>')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                                <form id="delete-form-<?= $article['id'] ?>" action="<?= base_url('admin/artikel/hapus/' . $article['id']) ?>" method="post" class="d-none">
                                    <?= csrf_field() ?>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
