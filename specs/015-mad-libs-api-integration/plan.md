# Plan: Mad Libs API integration

Spec: [./spec.md](./spec.md)

Move the train-ride template into `MadLibService`, make `POST /api/mad-libs` read eight words from a JSON body, validate them and return `{"story"}` or a `400` `{"error"}`. The home page wraps the inputs in a form, and `createMadLib` sends the words with `fetch` and returns the story. Update `AGENTS.md`.

## Technical context

- PHP `>=8.5`; PSR-4 `App\` → `app/src/`. No classes are added or renamed, so `dump-autoload` is not needed.
- `app/public/index.php` already has `POST /api/mad-libs` → `MadLibController::create`. Dispatcher unchanged: `GET /api/mad-libs` already returns 405 (plain text `Method Not Allowed`).
- `MadLibController` today: typed `IMadLibService` property, `new MadLibService()` in the constructor, `create($vars = [])` returns `501` `{"message":"Not implemented yet"}`.
- `IMadLibService::create(): string` and `MadLibService::create()` return `''` (stub).
- `mad-libs.js` exports `async function createMadLib({ noun, pluralNoun, adjective, verb, animal, food, number, emotion })` with the template literal (the template text moves to PHP verbatim).
- `main.js` reads the eight inputs with `readWord = (input) => input.value.trim()`, shows `alert-warning` "Please fill in all words" on an empty word, otherwise `alert-success` with the story. Uses a `click` listener on `#generateButton`.
- `Views/home/index.php`: eight inputs in a `row g-3 mb-4` grid (`numberInput` is `type="number"`), `button type="button" id="generateButton"`, `#result` (`d-none`, `role="status"`, `aria-live="polite"`).
- Lesson (`./lesson.md`): `json_decode(file_get_contents('php://input'), true)`, check for `null`; `fetch` with `method`/`headers`/`JSON.stringify`; `fetch` only rejects on network errors, so check `response.ok`; `submit` + `e.preventDefault()`.
- AGENTS.md: API routes under `/api/` set `Content-Type: application/json` and `echo json_encode(...)`; show user input with `textContent` only; Bootstrap only, no custom CSS.

## Target structure

Change:
- `app/src/Services/IMadLibService.php`
- `app/src/Services/MadLibService.php`
- `app/src/Controllers/MadLibController.php`
- `app/public/assets/js/mad-libs.js`
- `app/public/assets/js/main.js`
- `app/src/Views/home/index.php`
- `AGENTS.md`

Unchanged: `app/public/index.php`, `HomeController`, `HomeViewModel`, partials, Docker/nginx config, `composer.json`.

## Service

```php
interface IMadLibService
{
    /** @param array<string, string> $words keys: noun, pluralNoun, adjective, verb, animal, food, number, emotion */
    public function create(array $words): string;
}
```

`MadLibService::create(array $words): string` returns the template with the same text as today's `mad-libs.js`, e.g.:

```php
return "This morning I took the train from Amsterdam Centraal to Haarlem. "
    . "Of course NS announced a delay because of a {$words['noun']} on the tracks. "
    . "While we waited, a conductor walked through the carriage handing out free {$words['pluralNoun']}. "
    . "The carriage was so {$words['adjective']} that half the passengers started to {$words['verb']}. "
    . "Next to me, a {$words['animal']} was calmly eating a {$words['food']} as if this happened every day. "
    . "After {$words['number']} minutes we finally left, and everyone cheered. "
    . "I still made it to Inholland before my first class, feeling very {$words['emotion']}. Almost.";
```

- No validation, trimming or escaping in the service (it gets valid, trimmed words; output is JSON, shown with `textContent`).
- Remove the TODO comment.

## MadLibController

```php
private const WORD_KEYS = ['noun', 'pluralNoun', 'adjective', 'verb', 'animal', 'food', 'number', 'emotion'];

public function create($vars = [])
{
    header('Content-Type: application/json');

    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON']);
        return;
    }

    $words = [];
    foreach (self::WORD_KEYS as $key) {
        $value = $data[$key] ?? null;
        if (!is_string($value) || trim($value) === '') {
            http_response_code(400);
            echo json_encode(['error' => 'Please fill in all words']);
            return;
        }
        $words[$key] = trim($value);
    }

    http_response_code(200);
    echo json_encode(['story' => $this->madLibService->create($words)]);
}
```

- Body not valid JSON, or JSON that isn't an object/array (e.g. `null`, `"x"`, `42`) → `400` `{"error":"Invalid JSON"}`.
- Any of the eight keys missing, not a string (e.g. `42`, array, `null`), or empty after `trim` → `400` `{"error":"Please fill in all words"}`.
- The service gets only the eight keys, trimmed. Extra keys in the body are ignored.
- Never reads `$_POST`. Remove the stub comment and the 501 response.

## JS: `app/public/assets/js/mad-libs.js`

```js
// Sends the words to the API and returns the story it builds.
export async function createMadLib({ noun, pluralNoun, adjective, verb, animal, food, number, emotion }) {
  let response;
  let data;
  try {
    response = await fetch("/api/mad-libs", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ noun, pluralNoun, adjective, verb, animal, food, number, emotion }),
    });
    data = await response.json();
  } catch {
    // Server unreachable, or the response is not JSON (e.g. the plain-text 405/500).
    throw new Error("Something went wrong");
  }

  if (!response.ok) {
    throw new Error(data.error || "Something went wrong");
  }

  return data.story;
}
```

- Still one named async export, no default export, no DOM access, no story template.
- Every failure reaches the caller as an `Error` whose `message` is ready to show.

## View: `app/src/Views/home/index.php`

- Wrap the inputs grid and the button in `<form id="madLibForm" novalidate>` … `</form>`.
- `novalidate` so the browser's own validation (e.g. bad input in the `type="number"` field) does not block `submit`; the JS check handles empty fields. No `required` attributes.
- Button: `type="submit"` (keep `id="generateButton"` and classes).
- `#result` stays outside the form, unchanged. No other markup changes.

## JS: `app/public/assets/js/main.js`

- Replace the `generateButton` lookup with `const madLibForm = document.getElementById("madLibForm");`.
- `madLibForm.addEventListener("submit", async (e) => { e.preventDefault(); ... })`.
- Read and trim the eight words as now; keep the empty check unchanged (`alert alert-warning`, "Please fill in all words", `return` before any request).
- Then:

```js
try {
  const story = await createMadLib({ noun, pluralNoun, adjective, verb, animal, food, number, emotion });
  result.className = "alert alert-success";
  result.textContent = story;
} catch (error) {
  result.className = "alert alert-danger";
  result.textContent = error.message;
}
```

- `textContent` only; no `innerHTML`, no inline handlers.

## AGENTS.md

- Project structure:
  - `app/public/assets/js/`: `main.js` entry (form submit), `mad-libs.js` API client (`createMadLib` → `POST /api/mad-libs`).
  - `app/src/Services/`: `IMadLibService`, `MadLibService` (builds the train-ride story) — drop "(stub)".
- Request flow: add a bullet describing the API:
  - `POST /api/mad-libs`: JSON body `{"noun", "pluralNoun", "adjective", "verb", "animal", "food", "number", "emotion"}` (all non-empty strings), read with `json_decode(file_get_contents('php://input'), true)`. `200` `{"story": "..."}`; invalid JSON → `400` `{"error": "Invalid JSON"}`; missing/empty/non-string word → `400` `{"error": "Please fill in all words"}`. The controller validates; the service only builds the story.
- Leave all other sections unchanged.

## Implementation order

1. Change `IMadLibService` and `MadLibService` (template moved from `mad-libs.js`).
2. Rewrite `MadLibController::create`.
3. Check the API with `curl` (see Verification).
4. Change `Views/home/index.php` (form, submit button).
5. Rewrite `mad-libs.js`, then `main.js`.
6. Update `AGENTS.md`.
7. Verify (below).

## Verification

With `docker compose up` running (bash):

- `curl -i -X POST http://localhost/api/mad-libs -H "Content-Type: application/json" -d '{"noun":"cow","pluralNoun":"stroopwafels","adjective":"sticky","verb":"dance","animal":"goose","food":"bitterbal","number":"42","emotion":"proud"}'` → `200`, `Content-Type: application/json`, `{"story":"..."}` with all eight words.
- Same body with `"noun":"  "` or `noun` removed or `"number":42` → `400` `{"error":"Please fill in all words"}`.
- `-d 'not json'` and an empty body → `400` `{"error":"Invalid JSON"}`.
- `curl -i http://localhost/api/mad-libs` → `405`.
- Browser: fill all eight words, click the button → green story, no reload; also with Enter in a field. DevTools Network: `POST /api/mad-libs`, request payload JSON, response `{"story": ...}`.
- Leave a field empty (or spaces) → yellow "Please fill in all words"; no request in Network.
- Simulate an API error (e.g. temporarily change the fetch URL or stop the php container) → red alert with the message, no story; unreachable server / non-JSON response → "Something went wrong".
- Word `<img src=x onerror=alert(1)>` → shown as literal text in the story, no alert.
- `grep "This morning" app/public/assets/js/` → no match; the template lives only in `MadLibService.php`.
- Console has no errors.

## Out of scope

- Storing stories or words in the database; migrations, models, repositories
- Multiple templates, randomisation, new word types
- Number-specific validation (numeric check, range)
- Loading state, disabling the button during the request
- HTML or JSON bodies for the router's 404/405 responses; changes to `index.php`
- Automated tests, build tools, npm, custom CSS
