# Tasks: Mad Libs JS and API exercise

Plan: [./plan.md](./plan.md) · Spec: [./spec.md](./spec.md)

## Remove the hot sauce demo

- [x] Delete `HotSauceController`, `Models/HotSauce.php`, `IHotSauceService`, `HotSauceService`, `IHotSauceRepository`, `HotSauceRepository` (remove the empty `Repositories/` folder)
- [x] Delete `HotSaucesViewModel`, `HotSauceViewModel`, `HeroViewModel`
- [x] Delete `app/src/Views/hot-sauces/`, `partials/hero.php`, `partials/hot-sauce-card.php`
- [x] Delete `app/src/Data/` (incl. `hot-sauces.json`) and `app/public/assets/img/` (all images)
- [x] Do **not** touch `app/src/Framework/Repository.php`, migrations or `ArticlesSeeder.php`

## Home page (PHP)

- [x] `App\ViewModels\HomeViewModel(public string $title)`, data only
- [x] `HomeController::index($vars = [])`: `$model = new HomeViewModel('Mad Libs')`, `require` `Views/home/index.php`
- [x] `header.php`: `@var \App\ViewModels\HomeViewModel $model`; navbar brand text → `Mad Libs`
- [x] `footer.php`: `&copy; {year} Mad Libs`
- [x] `Views/home/index.php`: header; `<h1>` title; lead intro; three `col-md-4` labelled `form-control` inputs (`nounInput`, `adjectiveInput`, `verbInput`) with placeholders; `button type="button"` `#generateButton` (`btn btn-primary`); `<div id="result" class="d-none" role="status" aria-live="polite">`; `<script type="module" src="/assets/js/main.js">` before the footer partial; footer
- [x] No `<form>`, no inline `onclick`; all PHP output escaped with `htmlspecialchars`

## Front-end JS

- [x] `app/public/assets/js/mad-libs.js`: `export function createMadLib({ noun, adjective, verb })` returning the train-ride template literal from the plan (Haarlem–Amsterdam, NS delay, all three words); no default export, no DOM access
- [x] `app/public/assets/js/main.js`: `import { createMadLib } from "./mad-libs.js"`; `const` element lookups with `getElementById`; arrow `readWord = (input) => input.value.trim()`
- [x] Click handler (`addEventListener`): any word empty → `result.className = "alert alert-warning"`, `textContent = "Please fill in all words"`; else `"alert alert-success"` and `textContent = createMadLib({ noun, adjective, verb })`
- [x] Use `textContent` only (no `innerHTML`); no `var`, `fetch`, `async`/`await`; do **not** call `/api/mad-libs`

## API stub

- [x] `IMadLibService::create(): string`; `MadLibService::create()` returns `''` with a TODO comment (later: words in, mad lib out)
- [x] `MadLibController`: typed `IMadLibService` property, `new MadLibService()` in the constructor
- [x] `create($vars = [])`: calls `$this->madLibService->create()`; `http_response_code(501)`; `header('Content-Type: application/json')`; `echo json_encode(['message' => 'Not implemented yet'])`
- [x] Reads no request parameters

## Routes

- [x] `app/public/index.php`: remove both hot sauce routes
- [x] Add `GET /` → `HomeController::index` and `POST /api/mad-libs` → `MadLibController::create`; dispatcher code unchanged

## Autoload and docs

- [x] `docker compose run --rm php composer dump-autoload`
- [x] `AGENTS.md` project structure: new routes, controllers, services, `HomeViewModel`, `home/` view, partials (`header`, `footer`), `Framework/Repository.php`, `app/public/assets/js/`; remove Models/Repositories/`hot-sauces.json` lines
- [x] `AGENTS.md` request flow: example → `HomeController::index`; generic route-variable example; bullet on `/api/` JSON routes
- [x] `AGENTS.md` Models: remove the `HotSauce` bullet, keep the generic rules
- [x] `AGENTS.md`: add a Front-end JavaScript section (ES modules in `assets/js/`, `type="module"` entry, relative `.js` imports, no build step, `addEventListener`, `textContent`)
- [x] Keep database tables, seeder and command sections unchanged

## Verify

- [x] `GET /`: title, navbar and footer say "Mad Libs"; three labelled inputs and button
- [x] `cow` / `sticky` / `dance` + click → green alert with the train story containing all three words
- [x] Any input empty or whitespace → yellow "Please fill in all words", no story
- [x] `<b>x</b>` as a word is shown literally
- [x] Console has no errors; `main.js` and `mad-libs.js` load; no request to `/api/mad-libs`
- [x] `curl -i -X POST http://localhost/api/mad-libs` → 501, `Content-Type: application/json`, `{"message":"Not implemented yet"}`
- [x] `curl -i http://localhost/api/mad-libs` → 405; `GET /hot-sauces/1` → 404
- [x] No "sauce"/"Polderpit" in `app/` (excl. `vendor/`) or `AGENTS.md`; `assets/img/` and `src/Data/` gone
- [x] No `<style`, `style=` or CSS files in `app/`
- [x] `git status`: `Framework/Repository.php`, migrations and seeder unchanged
