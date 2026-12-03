# Plan: Hot sauce demo

Spec: [./spec.md](./spec.md)

Replace the article feature with a Bootstrap-only "De Hitte van Haarlem" demo: a landing page (`GET /`) and a detail page (`GET /hot-sauces/{id}`), served by a new `HotSauceController` → `HotSauceService` → `HotSauceRepository` stack that reads `app/src/Data/hot-sauces.json`. Remove all article PHP code, custom CSS and Pico, and update `AGENTS.md`.

## Technical context

- PHP `>=8.5`; PSR-4 `App\` → `app/src/`. New classes → run `docker compose run --rm php composer dump-autoload`.
- `app/public/index.php`: FastRoute `simpleDispatcher`; `NOT_FOUND` → 404 `Not Found`; `FOUND` → `new $class()` then `$controller->$method($vars)`. Dispatcher code unchanged; only the route list changes.
- `$vars['id']` is a string; cast with `(int)`.
- Existing pattern (`ArticleController`/`ArticleService`): typed interface property, `new` of the concrete class in the constructor; 404 via `http_response_code(404); echo 'Not Found'; return;`.
- View models use constructor property promotion (`public string $title, ...`).
- `app/src/Framework/Repository.php` opens a PDO connection in its constructor. `HotSauceRepository` must not extend it, so the pages work without MariaDB.
- Current `partials/header.php` prints `<h1>` with `$model->title` and loads Pico and `/assets/css/main.css`; `partials/footer.php` is a plain `<footer>`. Both are rewritten.
- Bootstrap current stable 5.x: **5.3.9** (npm `latest`). CDN URLs:
  - `https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css`
  - `https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js`
- Images in `app/public/assets/img/` (untracked, already present): eight bottle PNGs (600×1200, portrait) and `hot-sauce-hero.jpg` (2752×1536, a bottle in front of the Grote Kerk on the Grote Markt).
- Compose DB service name: `mysql`.

## Target structure

Delete:
- `app/src/Controllers/ArticleController.php`
- `app/src/Services/IArticleService.php`, `app/src/Services/ArticleService.php`
- `app/src/Repositories/IArticleRepository.php`, `app/src/Repositories/ArticleRepository.php`
- `app/src/Models/Article.php`
- `app/src/ViewModels/ArticlesViewModel.php`, `app/src/ViewModels/ArticleViewModel.php`
- `app/src/Views/articles/` (whole folder)
- `app/src/Views/partials/article.php`, `app/src/Views/partials/article-form.php`
- `app/public/assets/css/main.css` (and the now-empty `assets/css/` folder)

Add:
- `app/src/Controllers/HotSauceController.php`
- `app/src/Models/HotSauce.php`
- `app/src/Repositories/IHotSauceRepository.php`, `app/src/Repositories/HotSauceRepository.php`
- `app/src/Services/IHotSauceService.php`, `app/src/Services/HotSauceService.php`
- `app/src/ViewModels/HotSaucesViewModel.php`, `app/src/ViewModels/HotSauceViewModel.php`
- `app/src/Data/hot-sauces.json`
- `app/src/Views/hot-sauces/index.php`, `app/src/Views/hot-sauces/show.php`
- `app/src/Views/partials/hot-sauce-card.php`

Change:
- `app/public/index.php` (routes)
- `app/src/Views/partials/header.php`, `app/src/Views/partials/footer.php` (rewrite)
- `AGENTS.md`

Unchanged: `app/db/migrations/*CreateArticlesTable*`, `app/db/seeds/ArticlesSeeder.php`, `app/src/Framework/Repository.php`, dispatcher code in `index.php`, Docker/nginx config, `composer.json`.

## Routes (`app/public/index.php`)

Replace all seven `/articles` routes with:

```php
$r->addRoute('GET', '/', ['App\Controllers\HotSauceController', 'index']);
$r->addRoute('GET', '/hot-sauces/{id:\d+}', ['App\Controllers\HotSauceController', 'show']);
```

- `{id:\d+}` makes non-numeric ids fall through to the existing 404.

## Model (`App\Models\HotSauce`)

```php
class HotSauce
{
    public int $id;
    public string $name;
    public string $flavour;
    public string $tagline;
    public int $heat;          // 1–5
    public string $description;
    public float $price;       // euros
    public string $image;      // file name in app/public/assets/img/
}
```

- No constructor, no behaviour.

## Repository

`IHotSauceRepository`:

```php
public function getAll(): array;           // HotSauce[]
public function get(int $id): ?HotSauce;
```

`HotSauceRepository implements IHotSauceRepository` (does **not** extend `Framework\Repository`):

```php
/**
 * Reads the hot sauces from a hardcoded JSON file.
 *
 * WARNING — DEMO ONLY
 * Hardcoded JSON data is used here only so this Bootstrap demo runs without a database.
 * Do NOT do this in your own project: store your data in a real database, create the
 * tables with Phinx migrations and read them with PDO (see Framework\Repository).
 */
class HotSauceRepository implements IHotSauceRepository
{
    private const DATA_FILE = __DIR__ . '/../Data/hot-sauces.json';

    public function getAll(): array
    {
        $rows = json_decode(file_get_contents(self::DATA_FILE), true, flags: JSON_THROW_ON_ERROR);
        return array_map(fn(array $row) => $this->toHotSauce($row), $rows);
    }

    public function get(int $id): ?HotSauce
    {
        foreach ($this->getAll() as $hotSauce) {
            if ($hotSauce->id === $id) {
                return $hotSauce;
            }
        }
        return null;
    }

    private function toHotSauce(array $row): HotSauce
    {
        $hotSauce = new HotSauce();
        $hotSauce->id = (int) $row['id'];
        $hotSauce->name = $row['name'];
        $hotSauce->flavour = $row['flavour'];
        $hotSauce->tagline = $row['tagline'];
        $hotSauce->heat = (int) $row['heat'];
        $hotSauce->description = $row['description'];
        $hotSauce->price = (float) $row['price'];
        $hotSauce->image = $row['image'];
        return $hotSauce;
    }
}
```

## Service

- `IHotSauceService`: same two signatures as the repository interface.
- `HotSauceService implements IHotSauceService`: `private IHotSauceRepository $hotSauceRepository;` set to `new HotSauceRepository()` in the constructor; `getAll()` and `get()` pass through.

## View models

```php
class HotSaucesViewModel
{
    /** @param \App\Models\HotSauce[] $hotSauces */
    public function __construct(
        public string $title,
        /** @var \App\Models\HotSauce[] */
        public array $hotSauces,
    ) {}
}

class HotSauceViewModel
{
    public function __construct(
        public string $title,
        public HotSauce $hotSauce,
    ) {}
}
```

## Controller (`HotSauceController`)

```php
private IHotSauceService $hotSauceService;

public function __construct()
{
    $this->hotSauceService = new HotSauceService();
}

public function index($vars = [])
{
    $model = new HotSaucesViewModel('De Hitte van Haarlem', $this->hotSauceService->getAll());
    require __DIR__ . '/../Views/hot-sauces/index.php';
}

public function show($vars = [])
{
    $hotSauce = $this->hotSauceService->get((int) $vars['id']);
    if ($hotSauce === null) {
        http_response_code(404);
        echo 'Not Found';
        return;
    }
    $model = new HotSauceViewModel($hotSauce->name, $hotSauce);
    require __DIR__ . '/../Views/hot-sauces/show.php';
}
```

## Data (`app/src/Data/hot-sauces.json`)

A JSON array of eight objects, ids 1–8, keys in model order. Example entry:

```json
{
  "id": 6,
  "name": "Molen de Adriaan",
  "flavour": "Smoked chipotle",
  "tagline": "Grinds you down",
  "heat": 3,
  "description": "…2–3 sentences…",
  "price": 8.5,
  "image": "06-molen-de-adriaan-1.png"
}
```

| id | name | flavour | tagline | heat | image |
|----|------|---------|---------|------|-------|
| 1 | Spaarne Inferno | Red habanero* | Swim at your own risk | 4 | `01-spaarne-inferno-1.png` |
| 2 | Tulpengekte | Tomato & cayenne* | Heat may crash without warning | 3 | `02-tulpengekte-1.png` |
| 3 | Tegenwind | Salsa verde | Always in your face. Always. | 3 | `03-tegenwind-1.png` |
| 4 | Doe Normaal | Mild jalapeño* | Doe normaal, dan ben je al heet genoeg | 1 | `04-doe-normaal-1.png` |
| 5 | Poldermodel | Scotch bonnet | Hot, by consensus (after 6 meetings) | 4 | `05-poldermodel-1.png` |
| 6 | Molen de Adriaan | Smoked chipotle | Grinds you down | 3 | `06-molen-de-adriaan-1.png` |
| 7 | Hollandse Luchten | Ghost pepper | 100% grey, 0% mercy | 5 | `07-hollandse-luchten-1.png` |
| 8 | Frans Hals Heet | Smoked red pepper* | Laughing till you cry | 4 | `08-frans-hals-heet-1.png` |

- \* The label has no flavour line, so these are invented.
- Taglines and heat are copied from the labels (heat = number of filled dots). Names follow the spec table (`Doe Normaal`, not the label's `Doe normaal`).
- `description`: the implementer writes 2–3 English sentences per sauce, in the tone of the tagline.
- `price`: the implementer picks a value between 6 and 12 with at most 2 decimals (e.g. `6.95`, `8.5`, `11.95`). Hotter sauces may cost more.
- UTF-8, written as literal characters (`ñ`, `&`) rather than `\u` escapes.

## Partials

`partials/header.php`:

```php
<?php
/** @var \App\ViewModels\HotSaucesViewModel|\App\ViewModels\HotSauceViewModel $model */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($model->title) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar bg-dark" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">De Hitte van Haarlem</a>
    </div>
</nav>
```

- No `<h1>` in the header (each view has its own). No toggler, since the navbar has no other links.

`partials/footer.php`:

```php
<footer class="mt-auto py-4 bg-dark text-white-50">
    <div class="container text-center">
        &copy; <?= htmlspecialchars(date('Y')) ?> De Hitte van Haarlem
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

`partials/hot-sauce-card.php`:

```php
<?php
/** @var \App\Models\HotSauce $hotSauce */
?>
<div class="card h-100 shadow-sm">
    <img src="<?= htmlspecialchars('/assets/img/' . $hotSauce->image) ?>" class="card-img-top bg-light p-3" alt="<?= htmlspecialchars('Bottle of ' . $hotSauce->name) ?>">
    <div class="card-body">
        <h3 class="card-title h5">
            <a href="<?= htmlspecialchars('/hot-sauces/' . $hotSauce->id) ?>" class="stretched-link text-decoration-none text-reset"><?= htmlspecialchars($hotSauce->name) ?></a>
        </h3>
        <p class="card-text text-body-secondary"><?= htmlspecialchars($hotSauce->flavour) ?></p>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <span class="badge text-bg-danger"><?= htmlspecialchars('Heat ' . $hotSauce->heat . '/5') ?></span>
        <span class="fw-bold"><?= htmlspecialchars('€' . number_format($hotSauce->price, 2)) ?></span>
    </div>
</div>
```

- `stretched-link` makes the whole card clickable.
- Price format: `'€' . number_format($price, 2)` → `€8.50`. Heat: badge `Heat N/5`. Use the same formats on the detail page.

## Views

`hot-sauces/index.php` (hero: image on top, text below):

```php
<?php
/** @var \App\ViewModels\HotSaucesViewModel $model */
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <section class="text-center mb-5">
        <img src="/assets/img/hot-sauce-hero.jpg" class="img-fluid rounded shadow mb-4" alt="A bottle of De Hitte van Haarlem hot sauce on the Grote Markt in Haarlem">
        <h1 class="display-5 fw-bold">…headline…</h1>
        <p class="lead text-body-secondary">…one-line intro…</p>
    </section>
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
```

- The implementer writes the headline (e.g. "Hot sauce, brewed in Haarlem") and a one-line intro.
- Grid: 1 column below 576px, 2 from `sm`, 4 from `lg`.
- No empty-state branch is needed (the JSON always has eight sauces).

`hot-sauces/show.php`:

```php
<?php
/** @var \App\ViewModels\HotSauceViewModel $model */
$hotSauce = $model->hotSauce;
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <a href="/" class="btn btn-outline-secondary mb-4">Back to all sauces</a>
    <div class="row g-5 align-items-center">
        <div class="col-md-5">
            <img src="…/assets/img/{image}…" class="img-fluid rounded bg-light p-4" alt="Bottle of {name}">
        </div>
        <div class="col-md-7">
            <h1 class="display-5 fw-bold">{name}</h1>
            <p class="lead text-body-secondary">{flavour}</p>
            <p class="fst-italic">{tagline}</p>
            <p><span class="badge text-bg-danger fs-6">Heat {heat}/5</span></p>
            <p class="fs-3 fw-bold">€{price}</p>
            <p>{description}</p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
```

- Every `{…}` is printed with `htmlspecialchars`, URLs included.

## AGENTS.md

- Project structure:
  - Replace the Controllers/Models/Services/Repositories/ViewModels lines with the `HotSauce…` classes.
  - Views line: `views per area (hot-sauces/) and shared partials/ (header.php, footer.php, hot-sauce-card.php)`.
  - Add `app/src/Data/hot-sauces.json`: the demo's hardcoded sauce data, read by `HotSauceRepository`. Demo only: student projects use the database.
  - Add a routes note on the `index.php` line: `GET /` → `HotSauceController::index`, `GET /hot-sauces/{id:\d+}` → `show`.
  - Keep the `ArticlesSeeder` line.
- Request flow: the example becomes `$r->addRoute('GET', '/', ['App\Controllers\HotSauceController', 'index']);`; the route-variable bullet uses `/hot-sauces/{id:\d+}` as its example.
- Models: keep the database model rules. Replace `Article::class` with a generic `Model::class`. Add: "`HotSauce` is demo-only: its properties match the keys in `hot-sauces.json`, not a table."
- Views: replace "no CSS" with "Style with Bootstrap from the jsDelivr CDN only (pinned version); no custom CSS files, `<style>` blocks or `style` attributes."
- Keep the "Database tables" section (`articles`, migration, seeder) and the `seed:run -s ArticlesSeeder` command unchanged.

## Implementation order

1. Delete the article PHP files, views and partials, and `assets/css/main.css`.
2. Add `HotSauce` model, `app/src/Data/hot-sauces.json`.
3. Add repository interface + class, service interface + class.
4. Add both view models, then `HotSauceController`.
5. Replace the routes in `app/public/index.php`.
6. Rewrite `header.php` and `footer.php`; add `hot-sauce-card.php`, `hot-sauces/index.php`, `hot-sauces/show.php`.
7. `docker compose run --rm php composer dump-autoload`.
8. Update `AGENTS.md`.
9. Verify (below).

## Verification

With `docker compose up` running:

- `GET /` → 200; `<title>De Hitte van Haarlem</title>`; navbar brand links to `/`; hero `img` with `/assets/img/hot-sauce-hero.jpg`, `<h1>` and a lead line; 8 cards, each with image, name, flavour, `Heat N/5` badge, `€X.XX` price and a link to `/hot-sauces/{id}`; footer with the brand and the current year.
- `GET /hot-sauces/6` → 200; `<title>Molen de Adriaan</title>`; image, name, "Smoked chipotle", "Grinds you down", `Heat 3/5`, price, description, `Back to all sauces` → `/`.
- `GET /hot-sauces/9999` → 404 `Not Found`. `GET /hot-sauces/abc` → 404.
- `GET /articles` → 404.
- `docker compose stop mysql`; repeat `GET /` and `GET /hot-sauces/1` → still 200 with full content; then `docker compose start mysql`.
- No `Warning`, `Notice`, `Deprecated` or `Fatal` text in either response.
- `grep -rn "style" app/src/Views` → no `<style` or `style=`; the only `<link rel="stylesheet">` is Bootstrap 5.3.9 on jsDelivr; `app/public/assets/css/main.css` is gone.
- Browser at phone width (≤575px, e.g. dev tools 375px): the card grid shows 1 column; at desktop width, 4 columns.
- `git status`: article classes, views and partials deleted; the migration, `ArticlesSeeder.php` and `Framework/Repository.php` untouched.
- `HotSauceRepository` class DocBlock contains the demo-only warning.

## Out of scope

- Any page, view or layer beyond the two pages (no cart, ordering, search, filtering, admin, about/contact)
- HTML error pages for 404/405
- Database tables, migrations or seeders for hot sauces; dropping the `articles` table or changing the articles migration/seeder
- Navbar links other than the brand; dark mode toggle
- SRI `integrity` attributes, local copies or a build step for Bootstrap
- Image optimisation or new images
- Tests
