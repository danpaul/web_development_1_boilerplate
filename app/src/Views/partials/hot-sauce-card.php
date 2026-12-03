<?php
/** @var \App\Models\HotSauce $hotSauce */
?>
<div>
    <img src="<?= htmlspecialchars('/assets/img/' . $hotSauce->image) ?>"
        alt="<?= htmlspecialchars('Bottle of ' . $hotSauce->name) ?>">
    <div>
        <h3>
            <a href="<?= htmlspecialchars('/hot-sauces/' . $hotSauce->id) ?>"><?= htmlspecialchars($hotSauce->name) ?></a>
        </h3>
        <p><?= htmlspecialchars($hotSauce->flavour) ?></p>
    </div>
    <div>
        <span><?= htmlspecialchars('Heat ' . $hotSauce->heat . '/5') ?></span>
        <span><?= htmlspecialchars('€' . number_format($hotSauce->price, 2)) ?></span>
    </div>
</div>