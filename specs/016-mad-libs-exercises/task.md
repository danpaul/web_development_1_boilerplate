# Tasks: Mad Libs exercises

Plan: [./plan.md](./plan.md) · Spec: [./spec.md](./spec.md)

## Exercise 1 code

- [x] `main.js`: import `createMadLib` from `"./mad-libs"` (bug 2: no `.js`)
- [x] `main.js`: `getElementById("emotion")` for `emotionInput` (bug 3)
- [x] `main.js`: add `noun = noun.toLowerCase();` after the last `readWord` line, before the empty check (bug 4)
- [x] `main.js`: submit handler `(e) => {` without `async`, still using `await createMadLib(...)` (bug 1)
- [x] All other `main.js` code is the same as `git show f4007e9:app/public/assets/js/main.js`; all bugs are before `try`
- [x] `main.js`: brief comments (import, lookups, `readWord`, listener, empty check, `try`) that don't mention the bugs
- [x] `mad-libs.js`: code unchanged; add a comment above `return`

## Exercise 2 stubs

- [x] `mad-libs-api.js`: keep the header comment and the `export async function createMadLib({...})` signature; body is only the 5 TODO comments from the plan
- [x] `MadLibController::create`: remove the `json_decode(file_get_contents('php://input'), true)` line (leave `$data` undefined, no placeholder) and add a TODO
- [x] Replace each of the 3 `echo json_encode(...)` lines with a TODO comment
- [x] Keep `header(...)`, the `is_array` check, the validation loop, `http_response_code(...)` calls, the constant, property and constructor
- [x] Add brief comments (JSON response, object check, word validation) that don't reveal the solution
- [x] Don't change the route, `MadLibService`, `IMadLibService` or the view

## AGENTS.md

- [x] `assets/js/` bullet: `main.js` imports `mad-libs.js` (client-side) and has 4 intentional bugs (exercise 1); `mad-libs-api.js` is an exercise 2 stub
- [x] Controllers bullet: the JSON handling in `MadLibController::create` is an exercise 2 stub
- [x] Mention that the solutions are in `specs/016-mad-libs-exercises/`
- [x] Keep the `POST /api/mad-libs` API bullet and the other sections unchanged

## Exercise 1 docs

- [x] `exercise-1.md`: goal, pair-programming instructions, "there are 4 bugs, fix them one at a time from the console", submit with all words filled in
- [x] One hint per bug in console order, each naming the lesson slide (`async`/`await`, modules/import, DOM, `const`), without giving the fix
- [x] Done when: story, empty-field warning, no console errors, no `/api/mad-libs` request
- [x] `---` then the solution: Steps 1–4, each with the error, the before code and the after code (`f4007e9` code); Step 4 deletes the line
- [x] `exercise-1-slides.md`: front matter + `<style>` copied from `js_lesson.md`; `invert` title, `lead` content slides with the same content; "Solution" section with one slide per step at the end

## Exercise 2 docs

- [x] `exercise-2.md`: goal; pairs: A = front end (`main.js` import switch + `mad-libs-api.js`), B = back end (`MadLibController::create`); end by explaining solutions to each other
- [x] Start: switch the import to `./mad-libs-api.js`
- [x] List the front-end TODOs and back-end TODOs
- [x] Refer to the AJAX lesson slides: "POST requests with Fetch", "Handling form submit", "Working with data on the server", "Sending JSON to the browser"
- [x] Test steps (`curl` for the back end, browser Network tab for the front end) and "done when"
- [x] `---` then the solution: Step 1 import, Step 2 `mad-libs-api.js` body, Step 3 `php://input` + `json_decode`, Step 4 the three `echo json_encode(...)` lines, all matching `f4007e9`
- [x] `exercise-2-slides.md`: same front matter/style; same content split over slides; "Solution" section with the steps at the end

## Verify

- [x] Starting state: console shows bug 1; after each fix the next error appears, matching the table and hints
- [x] Exercise 1 solved (scratch copy): story shows, empty field → "Please fill in all words", no console errors, no `/api/mad-libs` request
- [x] `git diff f4007e9 -- app/src/Services app/src/Views app/public/index.php` is empty
- [x] Both solutions applied (scratch copy): `git diff f4007e9 -- app/` shows only comment changes
- [x] Exercise 2 solved: `curl` → `200` story / `400` Invalid JSON / `400` Please fill in all words; browser story via `POST`; stopped php container → red "Something went wrong"
- [x] Starting state: no `php://input`, `json_decode` or `json_encode` code in the controller (comments only); no `fetch` in `mad-libs-api.js`
- [x] No code comment reveals a bug
- [x] Both decks render in MARP and match their `.md` files
