## Goal

Connect the front-end Mad Libs demo to the back end. The PHP API builds the train-ride story from the submitted words, and the home page sends the words with `fetch` and shows the story it gets back. This reflects the AJAX lesson in `./lesson.md`.

## Requirements

- API `POST /api/mad-libs` → `App\Controllers\MadLibController::create` (existing route in `app/public/index.php`):
  - Reads the JSON request body with `json_decode(file_get_contents('php://input'), true)` (not `$_POST`)
  - Request body: `{"noun", "pluralNoun", "adjective", "verb", "animal", "food", "number", "emotion"}`, all strings. `number` is only checked for being non-empty, like the other words.
  - Success: `200` with `{"story": "..."}`
  - The body is not valid JSON, or any word is missing or empty after trimming: `400` with `{"error": "..."}` (e.g. "Please fill in all words")
  - The controller does this validation. The service is only called with valid words.
  - Every response sets `Content-Type: application/json` and uses `echo json_encode(...)`
- `IMadLibService::create(array $words): string` and `MadLibService` (`app/src/Services/`) build the story from the associative array of words. The train-ride template moves from `mad-libs.js` into the service, with the same text.
- Front end:
  - `app/public/assets/js/mad-libs.js`: `createMadLib({...})` stays a named async export, but sends the words to `/api/mad-libs` with `fetch` (`method: "POST"`, `Content-Type: application/json`, `JSON.stringify`) and returns the `story` from the response. It no longer contains the story template. If `response.ok` is false, it throws an `Error` with the response's `error` message, or "Something went wrong" if there is none.
  - `app/src/Views/home/index.php`: wrap the inputs in a `<form>` and make the button `type="submit"`
  - `app/public/assets/js/main.js`: listen for the form's `submit` event with `e.preventDefault()`. Keep the client-side "Please fill in all words" check before sending. Wrap the call in `try`/`catch`: on success show the story in an `alert-success`. On failure show the error's message in an `alert-danger`; network errors show "Something went wrong".
  - Show the result and errors with `textContent` only
- Update `AGENTS.md` so it no longer calls `MadLibService` a stub and describes the API's request and response.

## Acceptance Criteria

- Filling in all eight words and submitting the form (by clicking the button or pressing Enter) shows the train-ride story with those words, without a page reload. DevTools shows a `POST /api/mad-libs` request with a JSON body.
- `mad-libs.js` contains no story template. The story text comes from the API.
- Submitting with any field empty shows "Please fill in all words" and sends no request.
- `POST /api/mad-libs` with all words returns `200` and `{"story": "..."}`.
- `POST /api/mad-libs` with a missing or empty word, or a body that isn't JSON, returns `400` and `{"error": "..."}`.
- `GET /api/mad-libs` returns 405.
- If the API returns an error (e.g. a `400`, or the server is unreachable), the page shows the error message in a red alert and no story.
- A word such as `<img src=x onerror=alert(1)>` is shown as literal text.

## Out of Scope

- ...
