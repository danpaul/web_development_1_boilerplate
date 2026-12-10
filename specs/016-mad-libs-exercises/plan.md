# Plan: Mad Libs exercises

Spec: [./spec.md](./spec.md)

Turn the working code (commit `f4007e9`) into two exercises on this branch. Exercise 1: `main.js` imports the client-side `mad-libs.js` and has 4 bugs. Exercise 2: `mad-libs-api.js` and the JSON handling in `MadLibController::create` are stubs. Write student instructions with solutions (`.md`) and MARP decks for both, and update `AGENTS.md`.

## Technical context

- Solution reference: `git show f4007e9:<path>`. At `f4007e9`:
  - `main.js` imports `createMadLib` from `./mad-libs-api.js`. It reads the eight inputs with `readWord`. If a word is empty it shows `alert-warning`. Otherwise it calls `await createMadLib(...)` inside `try/catch`, shown as `alert-success` / `alert-danger`. It has no comments.
  - `mad-libs.js`: `export async function createMadLib({...})` returns the train-ride template (client side).
  - `mad-libs-api.js`: `fetch` `POST`, `response.json()` and the `try/catch`/`response.ok` handling, then returns `data.story`.
  - `MadLibController::create`: the full JSON version (see `specs/015-mad-libs-api-integration/plan.md`).
- All 4 bugs go in `main.js`, before its `try` block. Errors thrown inside `createMadLib` (in `mad-libs.js`) are caught by `main.js` and shown in the red alert, not in the console. So `mad-libs.js` only gets comments.
- Every bug fix must restore the `f4007e9` code exactly (apart from the import, which ends exercise 1 as `./mad-libs.js`).
- Lessons for slide format and topic names: `specs/014-mad-libs-js-api/js_lesson.md`, `specs/015-mad-libs-api-integration/lesson.md`. Both start with the same MARP front matter (`marp: true`, `theme: default`, `paginate: true`) and the same `<style>` block (hide fragments that aren't current). Section title slides use `<!-- class: invert -->`; content slides use `<!-- class: lead -->`.
- The route, `MadLibService`, `IMadLibService` and `Views/home/index.php` are unchanged.

## Target structure

Change:
- `app/public/assets/js/main.js` (bugs, import of `./mad-libs.js`, comments)
- `app/public/assets/js/mad-libs.js` (comments only)
- `app/public/assets/js/mad-libs-api.js` (empty body with TODOs)
- `app/src/Controllers/MadLibController.php` (JSON lines blanked, TODOs, comments)
- `AGENTS.md`

Add in `specs/016-mad-libs-exercises/`:
- `exercise-1.md`, `exercise-1-slides.md`
- `exercise-2.md`, `exercise-2-slides.md`

## Exercise 1 bugs (`main.js`)

Bugs in the order the console shows them:

| # | Bug (starting state) | Console error | Fix (= `f4007e9` code) | Lesson topic |
|---|---|---|---|---|
| 1 | Handler is `(e) => {` (no `async`) but uses `await createMadLib(...)` | `SyntaxError: await is only valid in async functions and the top level bodies of modules` (on load) | `async (e) => {` | `async` and `await` |
| 2 | `import { createMadLib } from "./mad-libs";` | `GET /assets/js/mad-libs 404 (Not Found)` (on load) | `"./mad-libs.js"` | JavaScript modules / `export` and `import` |
| 3 | `document.getElementById("emotion")` for `emotionInput` | `TypeError: Cannot read properties of null (reading 'value')` (on submit) | `"emotionInput"` | Interacting with the DOM / Example: read an input on click |
| 4 | Extra line `noun = noun.toLowerCase();` after the last `readWord` line, before the empty check | `TypeError: Assignment to constant variable.` (on submit) | Delete the line | Variables: `var`, `let` and `const` |

- Bug 4's fix is to delete the line, not to change `const` to `let`. The solution step says so.
- Bugs 3 and 4 are before `try`, so their errors reach the console.
- Every other line of `main.js` is the same as at `f4007e9`.

### `main.js` comments (they must not mention the bugs)

Add brief comments in these places:
- above the import: uses `createMadLib` to build the story
- above the `getElementById` block: looks up the form inputs, the form and the result box
- above `readWord`: reads an input's value without surrounding spaces
- above the listener: on submit, stop the page reload, read the words and show the story
- above the empty check: show a warning if any word is empty
- above `try`: build the story and show it, or show the error

## Exercise 1 `mad-libs.js`

- The code is unchanged from `f4007e9`. Keep the existing header comment; add a short comment above the `return` (fills the template with the words; nothing is sent to the server).

## Exercise 2 stubs

### `mad-libs-api.js`

Keep the header comment and the signature exactly as at `f4007e9`. The body holds only TODO comments:

```js
// Sends the words to the API and returns the story it builds.
export async function createMadLib({
  noun,
  pluralNoun,
  adjective,
  verb,
  animal,
  food,
  number,
  emotion,
}) {
  // TODO: send the eight words to POST /api/mad-libs with fetch
  //       (method, a Content-Type: application/json header, and a JSON.stringify body).
  // TODO: read the response body with response.json().
  // TODO: if the server can't be reached or the response isn't JSON, throw new Error("Something went wrong").
  // TODO: if response.ok is false, throw an Error with the response's error message (or "Something went wrong").
  // TODO: return the story from the response.
}
```

### `MadLibController::create`

`$data` stays undefined in the stub (no placeholder). Until students fill it in, PHP warns about the undefined variable and the endpoint returns `400` with an empty body.

```php
public function create($vars = [])
{
    // The response is always JSON.
    header('Content-Type: application/json');

    // TODO: read the raw request body (php://input) and decode the JSON
    //       into an associative array called $data.

    // The body must be a JSON object.
    if (!is_array($data)) {
        http_response_code(400);
        // TODO: send {"error": "Invalid JSON"} as JSON.
        return;
    }

    // Every word must be a non-empty string; keep the trimmed values.
    $words = [];
    foreach (self::WORD_KEYS as $key) {
        $value = $data[$key] ?? null;
        if (!is_string($value) || trim($value) === '') {
            http_response_code(400);
            // TODO: send {"error": "Please fill in all words"} as JSON.
            return;
        }
        $words[$key] = trim($value);
    }

    http_response_code(200);
    // TODO: send {"story": ...} as JSON, with the story from $this->madLibService->create($words).
}
```

- Keep the constant, property and constructor as they are. You can add a one-line comment above `WORD_KEYS` and the constructor.

## `AGENTS.md`

- Project structure, `app/public/assets/js/` bullet: `main.js` entry (form submit) imports `mad-libs.js`, the client-side `createMadLib`, and contains 4 intentional bugs (exercise 1). `mad-libs-api.js` is the API client stub (exercise 2: `createMadLib` → `POST /api/mad-libs`, empty body with TODOs).
- `app/src/Controllers/` bullet: `MadLibController::create` JSON handling (reading `php://input`, `json_decode`, `json_encode` responses) is an exercise 2 stub.
- Mention that the solutions are in `specs/016-mad-libs-exercises/` (`exercise-1.md`, `exercise-2.md`).
- Keep the `POST /api/mad-libs` request-flow bullet unchanged (it describes the finished API). Leave the other sections unchanged.

## `exercise-1.md`

1. Title, then a one-paragraph goal: fix the form so it shows the train-ride story built in the browser (no API).
2. **Work in pairs**: pair-program on all 4 bugs (one types, one navigates; swap after each bug).
3. **Instructions**:
   - `docker compose up`, open `http://localhost`, open DevTools → Console.
   - There are 4 bugs, all in `app/public/assets/js/`. Fix them one at a time: read the console error, fix it, reload, repeat.
   - Some errors only show when you submit the form. Submit with all eight words filled in.
   - Only fix bugs; don't add features or rewrite code.
4. **Hints**: one per bug, in console order, naming the lesson slide (see the table above). Don't give the fix. Hint 4: a `const` can't be reassigned; ask whether that line is needed at all.
5. **Done when**: all eight words → green story; an empty field → "Please fill in all words"; no console errors; Network tab shows no request to `/api/mad-libs`.
6. `---`, then **Solution**: Steps 1–4 in the table order. Each step names the error, the line, and shows the before and after code (the after code is the `f4007e9` code). Step 4 says to delete the line.

## `exercise-2.md`

1. Title, goal: the story now comes from the server through `POST /api/mad-libs`.
2. **Work in pairs**: student A does the front end (`main.js` import switch + `mad-libs-api.js`); student B does the back end (`MadLibController::create`). Afterwards, each student explains their solution to the other.
3. **Start**: both pull or sync the exercise 1 solution. Student A switches the import in `main.js` to `./mad-libs-api.js`.
4. **Front-end TODOs** (`mad-libs-api.js`): the same list as the stub comments.
5. **Back-end TODOs** (`MadLibController::create`): read `php://input` + `json_decode(..., true)` into `$data`; `echo json_encode` for the `Invalid JSON` error, the `Please fill in all words` error and the `{"story": ...}` response. The header, the `is_array` check, the validation loop and the `http_response_code` calls are already written.
6. **Lesson slides to review** (AJAX lesson): "POST requests with Fetch", "Handling form submit", "Working with data on the server", "Sending JSON to the browser".
7. **Test**: back end with the `curl` command from `specs/015-mad-libs-api-integration/plan.md` (valid body → `200` story; `not json` → `400` Invalid JSON; a missing word → `400`). Front end in the browser: the Network tab shows the `POST` with a JSON payload, and errors show in a red alert.
8. **Done when**: it behaves like before but the story comes from the API; then explain to each other.
9. `---`, then **Solution**: Step 1 import switch; Step 2 full `mad-libs-api.js` body (`f4007e9` code); Step 3 the controller's `php://input` / `json_decode` line; Step 4 the three `echo json_encode(...)` lines in place of their TODOs (`f4007e9` code).

## MARP decks (`exercise-1-slides.md`, `exercise-2-slides.md`)

- Copy the front matter and `<style>` block verbatim from `js_lesson.md`.
- Title slide (`invert`): "Exercise 1: Bug hunt" / "Exercise 2: Connecting to the API", with "Web Development 1".
- Content slides (`lead`) cover the same content as the matching `.md`: pairs, goal, instructions, hints / TODO lists, lesson slides, test, done when. Split slides that would overflow (e.g. front-end and back-end TODOs on separate slides).
- `invert` section slide "Solution", then one slide per solution step (exercise 2 may split Step 2 across two slides if it doesn't fit). The code is the same as in the `.md`.
- Separate slides with `---`. No images.

## Implementation order

1. Write `main.js` (comments + 4 bugs + `./mad-libs` import) and add comments to `mad-libs.js`.
2. Stub `mad-libs-api.js`.
3. Stub `MadLibController::create`.
4. Update `AGENTS.md`.
5. Write `exercise-1.md`, then `exercise-1-slides.md`.
6. Write `exercise-2.md`, then `exercise-2-slides.md`.
7. Verify (below).

## Verification

- Starting state in the browser: the console shows bug 1. After each fix (applied in a scratch copy or temporarily, then reverted), the next error appears, matching the table and the hints.
- Exercise 1 solved (apply steps 1–4 to a scratch copy): story with all words, the warning when a field is empty, no console errors, no `/api/mad-libs` request.
- `git diff f4007e9 -- app/src/Services app/src/Views app/public/index.php` → empty.
- Both exercises' solution steps applied to a scratch copy: `git diff f4007e9 -- app/` shows only comment lines (and the removed TODO comments).
- Exercise 2 solved: `curl` checks (`200` story, `400` Invalid JSON, `400` Please fill in all words), the browser shows the story via `POST`, and a stopped php container gives a red "Something went wrong".
- Exercise 2 starting state: `grep -n "php://input\|json_decode\|json_encode" app/src/Controllers/MadLibController.php` shows only comments; `mad-libs-api.js` has no `fetch`.
- No code comment reveals a bug (read them against the table).
- Both decks render with MARP (VS Code Marp preview or `npx @marp-team/marp-cli`) without broken slides, and match their `.md` files.

## Out of scope

- Changes to the route, `MadLibService`, `IMadLibService`, the view, `HomeController`
- New features, tests, build tools, npm, custom CSS
- Separate branches or tags per exercise state
- Changes to the lesson files in `specs/014-*` and `specs/015-*`
