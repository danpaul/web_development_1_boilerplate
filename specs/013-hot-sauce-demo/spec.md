## Goal

Turn this codebase into a demo site for the hot sauce company "De Hitte van Haarlem", used in class to show students how to build pages with Bootstrap. The article feature is replaced by a landing page and a detail page for each sauce. Both pages are styled only with Bootstrap and get their data from a hardcoded JSON file.

## Requirements

- Remove the article PHP code: `ArticleController`, `IArticleService`, `ArticleService`, `IArticleRepository`, `ArticleRepository`, the `Article` model, `ArticlesViewModel`, `ArticleViewModel`, `app/src/Views/articles/`, the partials `article.php` and `article-form.php`, and every `/articles` route in `app/public/index.php`.
- Keep the database files unchanged: the `CreateArticlesTable` migration, `ArticlesSeeder` and `app/src/Framework/Repository.php`. No table is dropped.
- Remove custom CSS: delete `app/public/assets/css/main.css` and the Pico CSS link.
- Routes (FastRoute, `app/public/index.php`), handled by `App\Controllers\HotSauceController`:
  - `GET /` → `index`
  - `GET /hot-sauces/{id}` → `show`, where `id` is numeric. An unknown id responds with HTTP 404 and `Not Found`, as `show` did for articles.
- New MVC layers, following the existing pattern (the controller and the service `new` their dependency in the constructor and type it as the interface):
  - `App\Models\HotSauce`: data only, no constructor arguments. Properties match the JSON keys: `int $id`, `string $name`, `string $flavour`, `string $tagline`, `int $heat` (1–5), `string $description`, `float $price` (euros), `string $image` (file name in `app/public/assets/img/`).
  - `App\Repositories\IHotSauceRepository` / `HotSauceRepository`: `getAll(): array` (of `HotSauce`) and `get(int $id): ?HotSauce`.
    - The repository reads and `json_decode`s `app/src/Data/hot-sauces.json` and maps each entry onto a `HotSauce`. It does not extend `Framework\Repository` and does not touch the database.
    - The class DocBlock carries a prominent warning: hardcoded JSON is for this demo only, and students must not use it in their own project but use a real database (via PDO and Phinx) instead.
  - `App\Services\IHotSauceService` / `HotSauceService`: `getAll()` and `get(int $id)`, passing through to the repository.
  - `App\ViewModels\HotSaucesViewModel(string $title, array $hotSauces)` for the landing page, and `HotSauceViewModel(string $title, HotSauce $hotSauce)` for the detail page. Data only.
- `app/src/Data/hot-sauces.json` holds the eight sauces, with ids 1–8 in image order:

  | id | name | image |
  |----|------|-------|
  | 1 | Spaarne Inferno | `01-spaarne-inferno-1.png` |
  | 2 | Tulpengekte | `02-tulpengekte-1.png` |
  | 3 | Tegenwind | `03-tegenwind-1.png` |
  | 4 | Doe Normaal | `04-doe-normaal-1.png` |
  | 5 | Poldermodel | `05-poldermodel-1.png` |
  | 6 | Molen de Adriaan | `06-molen-de-adriaan-1.png` |
  | 7 | Hollandse Luchten | `07-hollandse-luchten-1.png` |
  | 8 | Frans Hals Heet | `08-frans-hals-heet-1.png` |

  - `flavour`, `tagline` and `heat` are copied from each bottle's label (e.g. Molen de Adriaan: "Smoked chipotle", "Grinds you down", heat 3).
  - The implementer writes a 2–3 sentence `description` for each sauce and sets a `price` between €6 and €12.
- Images are already in `app/public/assets/img/` and served at `/assets/img/<file>`. The hero image is `hot-sauce-hero.jpg`.
- Views (`app/src/Views/hot-sauces/`):
  - `index.php`: header partial; a hero section with `hot-sauce-hero.jpg`, a short headline and a one-line intro written by the implementer; a responsive Bootstrap grid of cards, one per sauce, rendered with the card partial; footer partial. `<title>`: `De Hitte van Haarlem`.
  - `show.php`: header partial; the sauce's image, name, flavour, tagline, heat, price and description; a `Back to all sauces` link to `/`; footer partial. `<title>`: the sauce name.
- Partials (`app/src/Views/partials/`):
  - `header.php`: the document head with Bootstrap, and a Bootstrap navbar whose brand "De Hitte van Haarlem" links to `/`.
  - `footer.php`: a footer with the brand name and the current year, and the Bootstrap JS bundle.
  - `hot-sauce-card.php`, typed `/** @var \App\Models\HotSauce $hotSauce */`: a Bootstrap card showing the image, name, flavour, heat and price (formatted like `€8.50`), linking to `/hot-sauces/{id}`.
- Bootstrap: the current stable 5.x release, CSS and JS bundle, from the jsDelivr CDN, pinned to an exact version.
- Styling: only Bootstrap classes. No custom CSS file, `<style>` block or `style` attribute. Use Bootstrap components (navbar, cards, grid, buttons, badges) where possible.
- Follow the other `AGENTS.md` conventions: `@var` DocBlocks in views and partials; controllers assign `$model` and `require` the view; no render helper or base controller; all output, including URLs, escaped with `htmlspecialchars`. Run `composer dump-autoload` after adding the classes.
- Update `AGENTS.md`:
  - Replace the article entries in the project structure and the request-flow example with the hot sauce classes, views, partials, routes and `app/src/Data/hot-sauces.json`.
  - Change "no CSS" to: Bootstrap from the CDN only; no custom CSS, `<style>` blocks or `style` attributes.
  - Keep the notes on the `articles` table, the migration and the seeder.

## Acceptance Criteria

- No article controller, service, repository, model, view model, view, partial or route remains. The articles migration, `ArticlesSeeder` and `Framework/Repository.php` are still present.
- `app/public/assets/css/main.css` is gone. No page has a `<style>` block or `style` attribute, and no stylesheet is loaded other than Bootstrap from jsDelivr.
- `GET /` shows the navbar with the brand, a hero with `hot-sauce-hero.jpg`, a headline and intro copy, a grid of eight cards (image, name, flavour, heat, price), and the footer.
- Clicking a card opens `GET /hot-sauces/{id}`, which shows that sauce's image, name, flavour, tagline, heat, price and description, plus a `Back to all sauces` link to `/`.
- `GET /hot-sauces/9999` returns 404 `Not Found`.
- The pages work with the MariaDB container stopped. The sauce data comes from `app/src/Data/hot-sauces.json`.
- `HotSauceRepository`'s class DocBlock warns students not to use hardcoded JSON in their own project and to use a real database instead.
- The layout is responsive: the card grid reflows from several columns on desktop to one column on a phone-width screen.
- `AGENTS.md` describes the hot sauce structure and the Bootstrap-only styling rule.
- No PHP warnings or notices on either page.

## Out of Scope

- Any additional pages, views or architectural layers.
