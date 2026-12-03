<?php
/** @var \App\Models\HotSauce $hotSauce */
?>
<div class="card h-100 shadow-sm">
    <img src="<?= htmlspecialchars('/assets/img/' . $hotSauce->image) ?>" class="card-img-top bg-light p-3"
        alt="<?= htmlspecialchars('Bottle of ' . $hotSauce->name) ?>">
    <div class="card-body">
        <h3 class="card-title h5">
            <a href="<?= htmlspecialchars('/hot-sauces/' . $hotSauce->id) ?>"
                class="stretched-link text-decoration-none text-reset"><?= htmlspecialchars($hotSauce->name) ?></a>
        </h3>
        <p class="card-text text-body-secondary"><?= htmlspecialchars($hotSauce->flavour) ?></p>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <span class="badge text-bg-danger"><?= htmlspecialchars('Heat ' . $hotSauce->heat . '/5') ?></span>
        <span class="fw-bold"><?= htmlspecialchars('€' . number_format($hotSauce->price, 2)) ?></span>
    </div>
</div>