<?php
/** @var \App\ViewModels\HeroViewModel $hero */
?>
<section class="text-center mb-5">
    <img src="<?= htmlspecialchars('/assets/img/' . $hero->image) ?>" class="img-fluid rounded shadow mb-4" alt="<?= htmlspecialchars($hero->imageAlt) ?>">
    <h1 class="display-5 fw-bold"><?= htmlspecialchars($hero->headline) ?></h1>
    <p class="lead text-body-secondary"><?= htmlspecialchars($hero->intro) ?></p>
</section>
