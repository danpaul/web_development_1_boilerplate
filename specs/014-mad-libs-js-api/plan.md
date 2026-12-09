# Plan: Mad Libs JS and API exercise

Spec: [./spec.md](./spec.md)

Remove the hot sauce demo. `GET /` renders a Mad Libs page whose standalone ES-module JS (`main.js` + `mad-libs.js`) fills a train-ride story from three inputs. `POST /api/mad-libs` is a stub (`MadLibController` → `MadLibService`) that returns a fixed JSON placeholder with status 501. Update `AGENTS.md`.

## Technical context

- PHP `>=8.5`; PSR-4 `App\` → `app/src/`. After adding/removing classes run `docker compose run --rm php composer dump-autoload`.
- `app/public/index.php`: FastRoute `simpleDispatcher`; `NOT_FOUND` → 404 `Not Found`; `METHOD_NOT_ALLOWED` → 405 `Method Not Allowed`; `FOUND` → `new $class()` then `$controller->$method($vars)`. Dispatcher code unchanged; only the route list changes. `GET /api/mad-libs` gets 405 automatically once only `POST` is registered.
- Existing patterns (from `HotSauceController`/`HotSauceService`): typed interface property, `new` of the concrete class in the constructor; controller methods take `$vars = []`; view models use constructor property promotion.
- Views: assign `$model`, `require` the view; view `require`s `partials/header.php` and `partials/footer.php`. Escape with `htmlspecialchars`.
- Bootstrap **5.3.9** from jsDelivr (already in `header.php`/`footer.php`). No custom CSS, `<style>` or `style=`.
- nginx serves `app/public` as files, so `/assets/js/*.js` is served directly; ES modules work because the app runs on `http://localhost`.
- The JS lesson (`./js_lesson.md`) covers `const`/`let`, arrow functions, template literals, destructuring, `import`/`export`, `getElementById`, `addEventListener`, `textContent` (not `innerHTML` for user input).
- `app/src/Framework/Repository.php` stays (unused by this demo).

## Target structure

Delete:
- `app/src/Controllers/HotSauceController.php`
- `app/src/Models/HotSauce.php`
- `app/src/Services/IHotSauceService.php`, `app/src/Services/HotSauceService.php`
- `app/src/Repositories/IHotSauceRepository.php`, `app/src/Repositories/HotSauceRepository.php` (folder ends up empty → remove)
- `app/src/ViewModels/HotSaucesViewModel.php`, `HotSauceViewModel.php`, `HeroViewModel.php`
- `app/src/Views/hot-sauces/` (whole folder)
- `app/src/Views/partials/hero.php`, `app/src/Views/partials/hot-sauce-card.php`
- `app/src/Data/` (whole folder, incl. `hot-sauces.json`)
- `app/public/assets/img/` (all nine images, then the folder)

Add:
- `app/src/Controllers/HomeController.php`
- `app/src/Controllers/MadLibController.php`
- `app/src/Services/IMadLibService.php`, `app/src/Services/MadLibService.php`
- `app/src/ViewModels/HomeViewModel.php`
- `app/src/Views/home/index.php`
- `app/public/assets/js/mad-libs.js`
- `app/public/assets/js/main.js`

Change:
- `app/public/index.php` (routes)
- `app/src/Views/partials/header.php`, `app/src/Views/partials/footer.php` (branding + `@var`)
- `AGENTS.md`

Unchanged: `app/src/Framework/Repository.php`, migrations, `ArticlesSeeder.php`, Docker/nginx config, `composer.json`, dispatcher code.

## Routes (`app/public/index.php`)

Replace both hot sauce routes with:

```php
$r->addRoute('GET', '/', ['App\Controllers\HomeController', 'index']);
$r->addRoute('POST', '/api/mad-libs', ['App\Controllers\MadLibController', 'create']);
```

## View model (`App\ViewModels\HomeViewModel`)

```php
class HomeViewModel
{
    public function __construct(
        public string $title,
    ) {
    }
}
```

## HomeController

```php
namespace App\Controllers;

use App\ViewModels\HomeViewModel;

class HomeController
{
    public function index($vars = [])
    {
        $model = new HomeViewModel('Mad Libs');
        require __DIR__ . '/../Views/home/index.php';
    }
}
```

## Service

```php
interface IMadLibService
{
    public function create(): string;
}

class MadLibService implements IMadLibService
{
    // TODO: later this takes a set of words and returns a mad lib.
    public function create(): string
    {
        return '';
    }
}
```

## MadLibController

```php
namespace App\Controllers;

use App\Services\IMadLibService;
use App\Services\MadLibService;

class MadLibController
{
    private IMadLibService $madLibService;

    public function __construct()
    {
        $this->madLibService = new MadLibService();
    }

    public function create($vars = [])
    {
        // Stub: the result is not used yet. Later the words will come from the request body.
        $this->madLibService->create();

        http_response_code(501);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Not implemented yet']);
    }
}
```

- Reads no request parameters (`$_POST`, `php://input` untouched).
- Response: status **501**, `Content-Type: application/json`, body `{"message":"Not implemented yet"}`.

## Partials

`partials/header.php`:
- `/** @var \App\ViewModels\HomeViewModel $model */`
- Navbar brand text `Polderpit Hot Sauce Co.` → `Mad Libs` (still links to `/`). Everything else unchanged (Bootstrap 5.3.9 CSS, `<title>` from `$model->title`).

`partials/footer.php`:
- `&copy; <?= htmlspecialchars(date('Y')) ?> Mad Libs`. Bootstrap JS bundle unchanged.

## View (`app/src/Views/home/index.php`)

```php
<?php
/** @var \App\ViewModels\HomeViewModel $model */
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <h1 class="display-5 fw-bold"><?= htmlspecialchars($model->title) ?></h1>
    <p class="lead text-body-secondary">Fill in a noun, an adjective and a verb, then see what happens on your train ride to Amsterdam.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label for="nounInput" class="form-label">A noun</label>
            <input type="text" id="nounInput" class="form-control" placeholder="e.g. cow">
        </div>
        <div class="col-md-4">
            <label for="adjectiveInput" class="form-label">An adjective</label>
            <input type="text" id="adjectiveInput" class="form-control" placeholder="e.g. sticky">
        </div>
        <div class="col-md-4">
            <label for="verbInput" class="form-label">A verb</label>
            <input type="text" id="verbInput" class="form-control" placeholder="e.g. dance">
        </div>
    </div>
    <button type="button" id="generateButton" class="btn btn-primary mb-4">Make my mad lib</button>

    <div id="result" class="d-none" role="status" aria-live="polite"></div>
</main>
<script type="module" src="/assets/js/main.js"></script>
<?php require __DIR__ . '/../partials/footer.php'; ?>
```

- No `<form>` element (no submit/reload); the button is `type="button"`.
- `#result` is hidden (`d-none`) until the first click; JS replaces its `className`.
- The module script tag lives in this view (only the home page loads it), placed before the footer partial.

## JS: `app/public/assets/js/mad-libs.js`

```js
// Fills the train-ride story with the given words and returns the text.
export function createMadLib({ noun, adjective, verb }) {
  return `This morning I took the train from Haarlem to Amsterdam Centraal. ` +
    `Of course NS announced a delay because of a ${noun} on the tracks. ` +
    `The carriage was so ${adjective} that half the passengers started to ${verb}. ` +
    `Twenty minutes later we finally left, and I still made it to Inholland before my first class. Almost.`;
}
```

- Exactly one named export, no default export, no DOM access.
- The story text above is the template; wording may be tweaked but must keep the Haarlem–Amsterdam/NS theme and use all three words.

## JS: `app/public/assets/js/main.js`

```js
import { createMadLib } from "./mad-libs.js";

const nounInput = document.getElementById("nounInput");
const adjectiveInput = document.getElementById("adjectiveInput");
const verbInput = document.getElementById("verbInput");
const generateButton = document.getElementById("generateButton");
const result = document.getElementById("result");

const readWord = (input) => input.value.trim();

generateButton.addEventListener("click", () => {
  const noun = readWord(nounInput);
  const adjective = readWord(adjectiveInput);
  const verb = readWord(verbInput);

  if (!noun || !adjective || !verb) {
    result.className = "alert alert-warning";
    result.textContent = "Please fill in all words";
    return;
  }

  result.className = "alert alert-success";
  result.textContent = createMadLib({ noun, adjective, verb });
});
```

- Import path is relative with `.js` (`./mad-libs.js`).
- Output only via `textContent` (never `innerHTML`), so typed HTML is shown as text.
- No `fetch`, no `async`/`await`, no `var`, no inline `onclick`.

## AGENTS.md

- Project structure:
  - `index.php` line: routes `GET /` → `HomeController::index`, `POST /api/mad-libs` → `MadLibController::create`.
  - Controllers: `HomeController`, `MadLibController`.
  - Services: `IMadLibService`, `MadLibService` (stub).
  - ViewModels: `HomeViewModel`.
  - Views: `home/` and shared `partials/` (`header.php`, `footer.php`).
  - Add `app/src/Framework/Repository.php`: generic PDO base repository for student projects.
  - Add `app/public/assets/js/`: ES modules for the front-end demo (`main.js` entry, `mad-libs.js` generator).
  - Remove the Models, Repositories and `app/src/Data/hot-sauces.json` lines.
- Request flow: example route → `HomeController::index`; route-variable bullet uses a generic example (`/items/{id:\d+}`). Add a bullet: API routes live under `/api/`, set `Content-Type: application/json` and `echo json_encode(...)`.
- Models: keep the generic rules; remove the `HotSauce` demo-only bullet.
- Views: unchanged rules.
- Add a short **Front-end JavaScript** section: files in `app/public/assets/js/`; ES modules, entry loaded with `<script type="module" src="/assets/js/main.js">`; relative imports with `.js`; no build step or npm; `addEventListener` (no inline handlers); `textContent` for user input.
- Keep Database tables, seeder and commands sections unchanged.

## Implementation order

1. Delete hot sauce controller, model, services, repositories, view models, views, partials, `Data/` and `assets/img/`.
2. Add `HomeViewModel`, `HomeController`.
3. Add `IMadLibService`, `MadLibService`, `MadLibController`.
4. Replace routes in `app/public/index.php`.
5. Update `header.php`/`footer.php`; add `Views/home/index.php`.
6. Add `assets/js/mad-libs.js` and `assets/js/main.js`.
7. `docker compose run --rm php composer dump-autoload`.
8. Update `AGENTS.md`.
9. Verify (below).

## Verification

With `docker compose up` running:

- `GET /` → 200; `<title>Mad Libs</title>`; navbar brand and footer say "Mad Libs"; three labelled inputs and the button; `<script type="module" src="/assets/js/main.js">` present.
- Browser: fill `cow` / `sticky` / `dance`, click → green alert with the train story containing all three words.
- Leave any one input empty (or spaces only), click → yellow alert "Please fill in all words", no story.
- Type `<b>x</b>` as a word → shown literally, not bold.
- DevTools Console: no errors; Network: `main.js` and `mad-libs.js` load with 200; no request to `/api/mad-libs`.
- `curl -i -X POST http://localhost/api/mad-libs` → `501`, `Content-Type: application/json`, body `{"message":"Not implemented yet"}`.
- `curl -i http://localhost/api/mad-libs` → `405 Method Not Allowed`.
- `GET /hot-sauces/1` → 404.
- `grep -rni "sauce\|polderpit" app/ AGENTS.md` (excluding `app/vendor`) → no matches; `app/public/assets/img/` and `app/src/Data/` gone.
- No `<style`, `style=` or CSS files in `app/`.
- `git status`: `Framework/Repository.php`, migrations and seeder unchanged.

## Out of scope

- Any back-end mad lib logic: reading words from the request, validation, generating text, storing results
- Calling the API from the front end (`fetch`, async code)
- Multiple story templates, word types beyond noun/adjective/verb, randomisation
- HTML error pages for 404/405; JSON error responses
- Database tables, migrations or seeders; changes to `Framework/Repository.php`
- Custom CSS, build tools, npm, bundlers, tests
