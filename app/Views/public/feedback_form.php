<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Kirim Feedback') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f5f6fa; }
        .form-wrapper { max-width: 520px; margin: 60px auto; }
    </style>
</head>
<body>

<div class="form-wrapper">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="mb-3">Kirim Feedback</h4>

            <?php if (isset($validation)) : ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($validation->getErrors() as $error) : ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('feedback/kirim') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= esc(old('nama') ?? '') ?>" placeholder="Nama kamu">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email') ?? '') ?>" placeholder="email@contoh.com">
                </div>

                <div class="mb-3">
                    <label class="form-label">Pesan</label>
                    <textarea name="pesan" rows="4" class="form-control" placeholder="Tulis pesan/masukan..."><?= esc(old('pesan') ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">Kirim Feedback</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if (session()->getFlashdata('success')) : ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= esc(session()->getFlashdata('success'), 'js') ?>',
        timer: 2200,
        showConfirmButton: false
    });
<?php endif; ?>
</script>
</body>
</html>
