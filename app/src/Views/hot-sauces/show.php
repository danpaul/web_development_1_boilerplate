<?php
/** @var \App\ViewModels\HotSauceViewModel $model */
$hotSauce = $model->hotSauce;
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<main>
    <a href="/">Back to all sauces</a>
    <div>
        <div>
            <img src="<?= htmlspecialchars('/assets/img/' . $hotSauce->image) ?>" alt="<?= htmlspecialchars('Bottle of ' . $hotSauce->name) ?>">
        </div>
        <div>
            <h1><?= htmlspecialchars($hotSauce->name) ?></h1>
            <p><?= htmlspecialchars($hotSauce->flavour) ?></p>
            <p><?= htmlspecialchars($hotSauce->tagline) ?></p>
            <p><span><?= htmlspecialchars('Heat ' . $hotSauce->heat . '/5') ?></span></p>
            <p><?= htmlspecialchars('€' . number_format($hotSauce->price, 2)) ?></p>
            <p><?= htmlspecialchars($hotSauce->description) ?></p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
