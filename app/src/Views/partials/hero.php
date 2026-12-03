<?php
/** @var \App\ViewModels\HeroViewModel $hero */
?>
<section>
    <img src="<?= htmlspecialchars('/assets/img/' . $hero->image) ?>" alt="<?= htmlspecialchars($hero->imageAlt) ?>">
    <h1><?= htmlspecialchars($hero->headline) ?></h1>
    <p><?= htmlspecialchars($hero->intro) ?></p>
</section>
