<?php $currentUri = current_url(true)->getPath(); ?>
<nav class="sidebar p-3" style="width: 240px;">
    <h5 class="text-white mb-4"><i class="bi bi-journal-text"></i> Admin Artikel</h5>
    <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, 'admin/dashboard') ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, 'admin/artikel') ? 'active' : '' ?>" href="<?= base_url('admin/artikel') ?>">
                <i class="bi bi-file-earmark-text"></i> Artikel
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, 'admin/feedback') ? 'active' : '' ?>" href="<?= base_url('admin/feedback') ?>">
                <i class="bi bi-chat-dots"></i> Feedback
            </a>
        </li>
        <li class="nav-item mt-3">
            <a class="nav-link" href="<?= base_url('/') ?>">
                <i class="bi bi-box-arrow-left"></i> Lihat Halaman Publik
            </a>
        </li>
    </ul>
</nav>
<main class="content-wrapper flex-grow-1">
