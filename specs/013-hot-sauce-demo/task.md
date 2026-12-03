# Tasks: Hot sauce demo

Plan: [./plan.md](./plan.md) · Spec: [./spec.md](./spec.md)

## Remove articles and custom CSS

- [x] Delete `ArticleController`, `IArticleService`, `ArticleService`, `IArticleRepository`, `ArticleRepository`, `Models/Article.php`, `ArticlesViewModel`, `ArticleViewModel`
- [x] Delete `app/src/Views/articles/`, `partials/article.php`, `partials/article-form.php`
- [x] Delete `app/public/assets/css/main.css` (and the empty `css/` folder)
- [x] Do **not** touch the `CreateArticlesTable` migration, `ArticlesSeeder.php` or `Framework/Repository.php`; drop no tables

## Model and data

- [x] `App\Models\HotSauce`: `int $id`, `string $name`, `string $flavour`, `string $tagline`, `int $heat`, `string $description`, `float $price`, `string $image`; no constructor, no behaviour
- [x] `app/src/Data/hot-sauces.json`: eight entries, ids 1–8, using the name/flavour/tagline/heat/image table in the plan (invented flavours for ids 1, 2, 4 and 8)
- [x] Write a 2–3 sentence English `description` and a `price` between 6 and 12 (max 2 decimals) per sauce

## Repository and service

- [x] `IHotSauceRepository`: `getAll(): array`, `get(int $id): ?HotSauce`
- [x] `HotSauceRepository implements IHotSauceRepository`: reads `__DIR__ . '/../Data/hot-sauces.json'`, `json_decode` with `JSON_THROW_ON_ERROR`, maps each row to a `HotSauce` (cast `id`/`heat` to int, `price` to float); `get` loops over `getAll()`
- [x] `HotSauceRepository` does **not** extend `Framework\Repository` and does not use PDO
- [x] Class DocBlock with a prominent "DEMO ONLY" warning: no hardcoded JSON in your own project; use a real database (Phinx migrations + PDO)
- [x] `IHotSauceService` and `HotSauceService` (typed `IHotSauceRepository` property, `new HotSauceRepository()` in the constructor, pass-through methods)

## View models and controller

- [x] `HotSaucesViewModel(string $title, array $hotSauces)` with `HotSauce[]` DocBlocks; `HotSauceViewModel(string $title, HotSauce $hotSauce)`
- [x] `HotSauceController`: typed `IHotSauceService` property, `new HotSauceService()` in the constructor
- [x] `index`: `$model = new HotSaucesViewModel('De Hitte van Haarlem', getAll())`, `require` `Views/hot-sauces/index.php`
- [x] `show`: `get((int) $vars['id'])`; `null` → `http_response_code(404)`, `echo 'Not Found'`, return; else `HotSauceViewModel($hotSauce->name, $hotSauce)`, `require` `Views/hot-sauces/show.php`
- [x] No render helper or base controller

## Routes

- [x] `app/public/index.php`: remove all seven `/articles` routes
- [x] Add `GET /` → `HotSauceController::index` and `GET /hot-sauces/{id:\d+}` → `show`; dispatcher code unchanged

## Partials

- [x] `header.php`: `@var HotSaucesViewModel|HotSauceViewModel $model`; doctype, meta, `<title>` from `$model->title`, Bootstrap 5.3.9 CSS from jsDelivr; `<body class="d-flex flex-column min-vh-100">`; dark `navbar` with brand "De Hitte van Haarlem" → `/`; no `<h1>`, no Pico, no `main.css`
- [x] `footer.php`: `mt-auto` dark footer with `&copy; {year} De Hitte van Haarlem` (`date('Y')`, escaped); Bootstrap 5.3.9 JS bundle from jsDelivr; closes `</body></html>`
- [x] `hot-sauce-card.php`: `@var \App\Models\HotSauce $hotSauce`; `card h-100` with `card-img-top` image, name as `stretched-link` to `/hot-sauces/{id}`, flavour, `badge text-bg-danger` `Heat N/5`, price `'€' . number_format($price, 2)`

## Views

- [x] `hot-sauces/index.php`: `@var HotSaucesViewModel $model`; header; hero with `hot-sauce-hero.jpg` (`img-fluid`) on top, then an `<h1>` headline and a `lead` one-line intro (implementer writes both); `Our sauces` heading; `row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4` with one `col` per sauce using the card partial; footer
- [x] `hot-sauces/show.php`: `@var HotSauceViewModel $model`; header; `Back to all sauces` button link to `/`; two-column row (image `col-md-5`, details `col-md-7`) with name (`<h1>`), flavour, tagline, `Heat N/5` badge, `€X.XX` price, description; footer
- [x] Every output and URL escaped with `htmlspecialchars`
- [x] Bootstrap classes only: no CSS file, `<style>` block or `style` attribute anywhere

## Autoload and docs

- [x] `docker compose run --rm php composer dump-autoload`
- [x] `AGENTS.md` project structure: hot sauce classes, `hot-sauces/` views, partials (`header`, `footer`, `hot-sauce-card`), routes, `app/src/Data/hot-sauces.json` (demo only)
- [x] `AGENTS.md` request flow: example route `GET /` → `HotSauceController::index`; route-variable example `/hot-sauces/{id:\d+}`
- [x] `AGENTS.md` Models: `Article::class` → generic `Model::class`; add a note that `HotSauce` matches the JSON keys because it is demo-only
- [x] `AGENTS.md` Views: "no CSS" → Bootstrap from the jsDelivr CDN only (pinned); no custom CSS, `<style>` blocks or `style` attributes
- [x] Keep the `articles` table, migration, seeder notes and the `ArticlesSeeder` command in `AGENTS.md`

## Verify

- [x] `GET /`: title `De Hitte van Haarlem`; navbar brand → `/`; hero image, headline, intro; 8 cards (image, name, flavour, heat, price); footer with brand and year
- [x] Click a card → `/hot-sauces/{id}` with image, name, flavour, tagline, heat, price, description and `Back to all sauces` → `/`
- [x] `GET /hot-sauces/6`: "Molen de Adriaan", "Smoked chipotle", "Grinds you down", `Heat 3/5`
- [x] `GET /hot-sauces/9999` and `/hot-sauces/abc` → 404 `Not Found`; `GET /articles` → 404
- [x] `docker compose stop mysql` → both pages still work; then `docker compose start mysql`
- [x] No PHP warnings, notices or deprecations on either page
- [x] No `<style` / `style=` in `app/src/Views`; only Bootstrap from jsDelivr is loaded; `main.css` gone
- [ ] Phone width (≤575px): one card column; desktop: four columns
- [x] `git status`: migration, `ArticlesSeeder.php` and `Framework/Repository.php` unchanged
