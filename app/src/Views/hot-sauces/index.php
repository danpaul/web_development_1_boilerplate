<?php
/** @var \App\ViewModels\HotSaucesViewModel $model */
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <?php $hero = $model->hero; ?>
    <?php require __DIR__ . '/../partials/hero.php'; ?>
    <section>
        <h2 class="mb-4">Our sauces</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($model->hotSauces as $hotSauce): ?>
                <div class="col">
                    <?php require __DIR__ . '/../partials/hot-sauce-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
