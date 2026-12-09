<?php
/** @var \App\ViewModels\HomeViewModel $model */
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h1 class="display-5 fw-bold"><?= htmlspecialchars($model->title) ?></h1>
            <p class="lead text-body-secondary">Fill in a few words, then see what happens on your train ride to
                Haarlem.</p>
            <img src="/assets/img/trainride.jpeg" class="img-fluid rounded shadow-sm mb-4"
                 alt="A packed NS intercity train to Haarlem with a 55-minute delay on the display, full of passengers, a bike, a plant and a dog">

            <form id="madLibForm" novalidate>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label for="nounInput" class="form-label">A noun</label>
                        <input type="text" id="nounInput" class="form-control" placeholder="e.g. cow">
                    </div>
                    <div class="col-sm-6">
                        <label for="pluralNounInput" class="form-label">A plural noun</label>
                        <input type="text" id="pluralNounInput" class="form-control" placeholder="e.g. stroopwafels">
                    </div>
                    <div class="col-sm-6">
                        <label for="adjectiveInput" class="form-label">An adjective</label>
                        <input type="text" id="adjectiveInput" class="form-control" placeholder="e.g. sticky">
                    </div>
                    <div class="col-sm-6">
                        <label for="verbInput" class="form-label">A verb</label>
                        <input type="text" id="verbInput" class="form-control" placeholder="e.g. dance">
                    </div>
                    <div class="col-sm-6">
                        <label for="animalInput" class="form-label">An animal</label>
                        <input type="text" id="animalInput" class="form-control" placeholder="e.g. goose">
                    </div>
                    <div class="col-sm-6">
                        <label for="foodInput" class="form-label">A food</label>
                        <input type="text" id="foodInput" class="form-control" placeholder="e.g. bitterbal">
                    </div>
                    <div class="col-sm-6">
                        <label for="numberInput" class="form-label">A number</label>
                        <input type="number" id="numberInput" class="form-control" placeholder="e.g. 42">
                    </div>
                    <div class="col-sm-6">
                        <label for="emotionInput" class="form-label">An emotion</label>
                        <input type="text" id="emotionInput" class="form-control" placeholder="e.g. proud">
                    </div>
                </div>
                <button type="submit" id="generateButton" class="btn btn-primary mb-4">Make my mad lib</button>
            </form>

            <div id="result" class="d-none" role="status" aria-live="polite"></div>
        </div>
    </div>
</main>
<script type="module" src="/assets/js/main.js"></script>
<?php require __DIR__ . '/../partials/footer.php'; ?>
