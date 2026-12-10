## Goal

Turn the working Mad Libs demo into two sequential class exercises on this branch: a JavaScript bug-fixing exercise (no API) based on `specs/014-mad-libs-js-api/js_lesson.md`, and an API integration exercise based on `specs/015-mad-libs-api-integration/lesson.md`. Each exercise has a student instruction file, MARP slides, and solution steps that lead back to the current working code.

## Requirements

- Both exercises live on this branch, in sequence. The current code (commit `f4007e9`) is the solution: completing exercise 1 and then exercise 2 restores its behaviour.
- Exercise 1 (bug fixing, no API):
  - `app/public/assets/js/main.js` imports `createMadLib` from the client-side `mad-libs.js` (which builds the story in the browser).
  - Introduce exactly 4 small bugs in `main.js` / `mad-libs.js`, each showing as a console error and each tied to a JS lesson topic:
    - an import path without the `.js` extension (module fails to load)
    - `await` used inside a handler that isn't `async` (SyntaxError)
    - a wrong element id passed to `getElementById`, so the code reads from `null` (`Cannot read properties of null`)
    - reassigning a `const` (`TypeError: Assignment to constant variable`)
  - Students only fix bugs; they don't write new features. Once fixed, the form shows the train-ride story built in the browser, with no API request.
- Exercise 2 (API integration):
  - Students start by switching the import in `main.js` to `./mad-libs-api.js`.
  - `app/public/assets/js/mad-libs-api.js`: `createMadLib({...})` stays a named async export with the same parameters, but its body is empty (with TODO comments). Students write the `fetch` `POST` to `/api/mad-libs` with `Content-Type: application/json` and `JSON.stringify`, `response.json()`, the `response.ok` check that throws an `Error` with the response's `error` message (or "Something went wrong"), the "Something went wrong" catch for network/non-JSON errors, and the return of `data.story`.
  - `app/src/Controllers/MadLibController.php` `create()`: reading the body with `file_get_contents('php://input')`, `json_decode(..., true)`, and every `echo json_encode(...)` response (the `400` errors and the `200` story) are blank with TODO comments. The `header('Content-Type: application/json')` call, the `is_array` check, the validation loop and `http_response_code(...)` calls stay written.
  - The route, `MadLibService`, `IMadLibService` and the view stay unchanged.
- Code comments: add brief comments in key areas of `main.js`, `mad-libs.js`, `mad-libs-api.js` and `MadLibController.php` saying what the code does or should do. Comments must not reveal the bugs.
- Files in `specs/016-mad-libs-exercises/`:
  - `exercise-1.md`, `exercise-2.md`: student instructions, then separate step-by-step solution steps.
  - `exercise-1-slides.md`, `exercise-2-slides.md`: MARP decks using the same front matter and style block as the lessons, with the solution steps on the final slides.
  - Exercise 1 text says there are 4 bugs, to fix them one at a time from the browser console, and gives one lesson-topic hint per bug.
  - Both exercises are done in pairs. Exercise 1: the pair pair-programs on all 4 bugs. Exercise 2: one student takes the front end (`main.js` import switch and `mad-libs-api.js`), the other the back end (`MadLibController::create`); afterwards they explain their solutions to each other. The `.md` files and slides state these instructions.
  - Exercise 2 text lists the TODOs (JS and PHP) and refers to the relevant slides in the AJAX lesson (POST requests with Fetch, Handling form submit, Working with data on the server, Sending JSON to the browser).
- Update `AGENTS.md`: `main.js` imports `mad-libs.js`, which contains 4 intentional bugs (exercise 1); `mad-libs-api.js` and the JSON handling in `MadLibController::create` are exercise stubs (exercise 2); solutions are in `specs/016-mad-libs-exercises/`. Keep the API description.
- Follow the `AGENTS.md` front-end conventions (ES modules, `addEventListener`, `textContent`).

## Acceptance Criteria

- In the exercise 1 starting state, the browser console shows the 4 bugs as errors (one at a time as each is fixed), and each matches the bug list and hints in `exercise-1.md`.
- After applying the exercise 1 solution steps, submitting all eight words shows the train-ride story with no console errors and no network request to `/api/mad-libs`. Submitting with an empty field shows "Please fill in all words".
- In the exercise 2 starting state, `mad-libs-api.js` has an empty `createMadLib` body and `MadLibController::create` has no `php://input` read, `json_decode` or `json_encode`. All other code is unchanged from the solution.
- After applying the exercise 2 solution steps, the app behaves like commit `f4007e9`: the story comes from `POST /api/mad-libs` with a JSON body, invalid JSON or a missing word returns `400` with `{"error": "..."}`, and API errors show in a red alert.
- The code in each solution step matches the code at commit `f4007e9`.
- `exercise-1.md` and its slides tell students to pair-program. `exercise-2.md` and its slides split the work into front end and back end, as listed in the requirements, and end with each student explaining their solution to the other.
- Both MARP files render with MARP and contain the same exercise and solution content as the matching `.md` files.

## Out of Scope

