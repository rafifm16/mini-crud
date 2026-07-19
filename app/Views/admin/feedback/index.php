<?= view('templates/head', ['title' => $title]) ?>
<?= view('templates/side_nav') ?>

<h3 class="mb-4">Feedback Pengguna</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Tanggal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($feedbacks)) : ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada feedback.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($feedbacks as $i => $fb) : ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($fb['nama']) ?></td>
                            <td><?= esc($fb['email']) ?></td>
                            <td><?= esc($fb['pesan']) ?></td>
                            <td><?= esc($fb['created_at']) ?></td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete('delete-fb-<?= $fb['id'] ?>')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                                <form id="delete-fb-<?= $fb['id'] ?>" action="<?= base_url('admin/feedback/hapus/' . $fb['id']) ?>" method="post" class="d-none">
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
