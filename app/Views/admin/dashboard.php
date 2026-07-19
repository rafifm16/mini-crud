<?= view('templates/head', ['title' => $title]) ?>
<?= view('templates/side_nav') ?>

<h3 class="mb-4">Dashboard</h3>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card card-stat shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Total Artikel</div>
                <h2 class="text-primary"><?= esc($total_artikel) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Artikel Publish</div>
                <h2 class="text-success"><?= esc($artikel_publish) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Artikel Draft</div>
                <h2 class="text-warning"><?= esc($artikel_draft) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted small">Total Feedback</div>
                <h2 class="text-info"><?= esc($total_feedback) ?></h2>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>
