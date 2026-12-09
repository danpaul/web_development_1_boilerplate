# Tasks: Mad Libs API integration

Plan: [./plan.md](./plan.md) · Spec: [./spec.md](./spec.md)

## Service

- [x] `IMadLibService::create(array $words): string` (DocBlock lists the eight keys)
- [x] `MadLibService::create(array $words): string` returns the train-ride story, same text as today's `mad-libs.js`, using `$words['noun']` … `$words['emotion']`
- [x] No validation, trimming or escaping in the service; remove the TODO comment

## Controller

- [x] `MadLibController`: `private const WORD_KEYS` with the eight keys
- [x] `create()`: `header('Content-Type: application/json')` first; read body with `json_decode(file_get_contents('php://input'), true)` (do **not** use `$_POST`)
- [x] Result not an array → `400` `{"error":"Invalid JSON"}`, return
- [x] Any key missing, not a string, or empty after `trim` → `400` `{"error":"Please fill in all words"}`, return
- [x] Build `$words` with only the eight trimmed values; call the service only with valid words
- [x] Success → `200` `echo json_encode(['story' => ...])`
- [x] Remove the stub comment and the 501 response; keep constructor and typed property as is

## View

- [x] `Views/home/index.php`: wrap inputs grid and button in `<form id="madLibForm" novalidate>`
- [x] Button `type="submit"` (keep `id="generateButton"` and classes)
- [x] No `required` attributes; `#result` stays outside the form, unchanged

## Front-end JS

- [x] `mad-libs.js`: `createMadLib({...})` stays a named async export; remove the story template
- [x] `fetch("/api/mad-libs", { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ ...eight words }) })`, then `response.json()`, both in one `try`
- [x] `catch` (network error or non-JSON response) → `throw new Error("Something went wrong")`
- [x] `!response.ok` → `throw new Error(data.error || "Something went wrong")`; otherwise return `data.story`
- [x] `main.js`: look up `#madLibForm`; `submit` listener with `e.preventDefault()`; drop the button click listener
- [x] Keep the trim + empty check (`alert alert-warning`, "Please fill in all words") and return before any request
- [x] `try`: `alert alert-success` + story; `catch (error)`: `alert alert-danger` + `error.message`
- [x] `textContent` only, no `innerHTML`, no inline handlers

## Docs

- [x] `AGENTS.md` project structure: `MadLibService` no longer "(stub)"; `mad-libs.js` described as API client, `main.js` as form submit entry
- [x] `AGENTS.md` request flow: bullet for `POST /api/mad-libs` (JSON body with eight string words via `php://input`; `200` `{"story"}`; `400` `{"error":"Invalid JSON"}` / `{"error":"Please fill in all words"}`; controller validates, service builds the story)
- [x] Leave other `AGENTS.md` sections unchanged

## Verify

- [x] `curl` POST with all eight words → `200`, `Content-Type: application/json`, `{"story":...}` containing them
- [x] Missing word, whitespace-only word, or `"number":42` → `400` `{"error":"Please fill in all words"}`
- [x] `not json` body and empty body → `400` `{"error":"Invalid JSON"}`
- [x] `GET /api/mad-libs` → `405`
- [ ] Browser: all words + click → green story without reload; same with Enter; Network shows `POST /api/mad-libs` with a JSON payload
- [ ] Empty field → yellow "Please fill in all words", no request sent
- [ ] API error / server unreachable → red alert with the message ("Something went wrong" when unreachable), no story
- [ ] `<img src=x onerror=alert(1)>` shown as literal text
- [x] `mad-libs.js` contains no story template (`grep "This morning" app/public/assets/js/` → nothing)
- [ ] Console has no errors
