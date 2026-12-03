<?php
/** @var \App\ViewModels\HotSaucesViewModel $model */
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<main>
    <?php $hero = $model->hero; ?>
    <?php require __DIR__ . '/../partials/hero.php'; ?>
    <section>
        <h2>Our sauces</h2>
        <div>
            <?php foreach ($model->hotSauces as $hotSauce): ?>
                <div>
                    <?php require __DIR__ . '/../partials/hot-sauce-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
