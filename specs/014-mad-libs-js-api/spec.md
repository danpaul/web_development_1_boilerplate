## Goal

Turn the project into a Mad Libs JavaScript and API exercise. Remove the hot sauce demo. The home page gets a standalone front-end Mad Libs demo built with JS modules, which reflects the lesson in `./js_lesson.md`. The back end gets a POST stub route that will later generate mad libs from a set of words.

## Requirements

- Remove all hot sauce code, examples and copy:
  - `HotSauceController`, `HotSauce` model, `IHotSauceService`/`HotSauceService`, `IHotSauceRepository`/`HotSauceRepository`
  - `HotSaucesViewModel`, `HotSauceViewModel`, `HeroViewModel`
  - `app/src/Views/hot-sauces/`, partials `hero.php` and `hot-sauce-card.php`
  - `app/src/Data/hot-sauces.json` and all images in `app/public/assets/img/`
  - Hot sauce branding in `header.php`/`footer.php` (e.g. "Polderpit Hot Sauce Co."), replaced with "Mad Libs"
- Keep the generic `app/src/Framework/Repository.php`.
- Routes in `app/public/index.php`:
  - `GET /` → `App\Controllers\HomeController::index`, which passes a `HomeViewModel` (`title` = "Mad Libs", in `app/src/ViewModels/`) as `$model` and renders `app/src/Views/home/index.php` with the shared header/footer partials
  - `POST /api/mad-libs` → `App\Controllers\MadLibController::create`
  - Remove the hot sauce routes
- POST stub:
  - `MadLibController::create` calls `MadLibService` (through `IMadLibService`) in `app/src/Services/`
  - It reads no request parameters and responds with a fixed JSON placeholder (e.g. `{"message": "Not implemented yet"}`) and a `Content-Type: application/json` header
  - Later it will take a set of words and return a mad lib. That is not part of this spec.
- Front-end demo on the home page:
  - `app/public/assets/js/mad-libs.js`: exports a named function (e.g. `export function createMadLib({ noun, adjective, verb })`) that fills one fixed story template (a template literal) with the words and returns the text
  - `app/public/assets/js/main.js`: the entry module, loaded with `<script type="module" src="/assets/js/main.js">`. It imports the generator, reads the inputs when the button is clicked (`addEventListener`) and shows the result with `textContent`
  - Uses the lesson's concepts: `const`/`let`, arrow functions, template literals, destructuring, `import`/`export`, DOM selection, events. No async code.
  - Interface: three labelled text inputs (a noun, an adjective, a verb) and a button. The result is shown on the page.
  - If any input is empty (after trimming), show a short "Please fill in all words" message instead of the mad lib
  - Theme: a light, humorous train ride that an Inholland student will recognise (e.g. NS delays, the Haarlem–Amsterdam train)
  - Standalone: it does not call the POST stub
- Styling: Bootstrap from the jsDelivr CDN only, as in `AGENTS.md`. No custom CSS.
- Update `AGENTS.md` so it describes the new structure and routes instead of the hot sauce demo.

## Acceptance Criteria

- No hot sauce code, data, images or copy remain in `app/` or `AGENTS.md`.
- `GET /` shows the Mad Libs exercise. Entering a noun, an adjective and a verb and clicking the button displays the train-ride story with those words.
- Clicking the button with any input empty shows the "Please fill in all words" message and no story.
- The header, footer and page title say "Mad Libs".
- `app/public/assets/js/main.js` and `app/public/assets/js/mad-libs.js` exist. `mad-libs.js` exports the generator as a named export, and `main.js` imports it.
- `POST /api/mad-libs` returns the JSON placeholder. `GET /api/mad-libs` returns 405.

## Out of Scope

- Any back-end work beyond the POST stub
- Any integration between the front-end JS and the API. The JS is front-end only and standalone.
