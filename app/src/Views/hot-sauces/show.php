<?php
/** @var \App\ViewModels\HotSauceViewModel $model */
$hotSauce = $model->hotSauce;
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <a href="/" class="btn btn-outline-secondary mb-4">Back to all sauces</a>
    <div class="row g-5 align-items-center">
        <div class="col-md-5">
            <img src="<?= htmlspecialchars('/assets/img/' . $hotSauce->image) ?>" class="img-fluid rounded bg-light p-4" alt="<?= htmlspecialchars('Bottle of ' . $hotSauce->name) ?>">
        </div>
        <div class="col-md-7">
            <h1 class="display-5 fw-bold"><?= htmlspecialchars($hotSauce->name) ?></h1>
            <p class="lead text-body-secondary"><?= htmlspecialchars($hotSauce->flavour) ?></p>
            <p class="fst-italic"><?= htmlspecialchars($hotSauce->tagline) ?></p>
            <p><span class="badge text-bg-danger fs-6"><?= htmlspecialchars('Heat ' . $hotSauce->heat . '/5') ?></span></p>
            <p class="fs-3 fw-bold"><?= htmlspecialchars('€' . number_format($hotSauce->price, 2)) ?></p>
            <p><?= htmlspecialchars($hotSauce->description) ?></p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
