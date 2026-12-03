# Tasks: Bootstrap exercise

Plan: [./plan.md](./plan.md) · Spec: [./spec.md](./spec.md)

## Screenshots (before any file is stripped)

- [x] Confirm `http://localhost/` and `http://localhost/hot-sauces/1` load fully styled
- [x] In the scratchpad: `npm init -y`, `npm i playwright-core`; do **not** add `package.json` or `node_modules` to the repo
- [x] Script: installed Chrome (`channel: 'chrome'`), viewport 1280×800, `deviceScaleFactor: 1`, `waitUntil: 'networkidle'`
- [x] `screenshots/student-1-hero.png`: `/`, first `main > section` (hero)
- [x] `screenshots/student-2-layout.png`: `/`, full page
- [x] `screenshots/student-3-card.png`: `/`, first `.card` (Spaarne Inferno)
- [x] `screenshots/student-4-detail.png`: `/hot-sauces/1`, `main`
- [x] Open each PNG and check it shows the styled part

## Strip classes

- [x] Remove every `\s+class="[^"]*"` from `partials/hero.php`, `hot-sauces/index.php`, `partials/hot-sauce-card.php`, `hot-sauces/show.php`
- [x] Change nothing else: DocBlocks, PHP, `htmlspecialchars`, `require`s, `src`/`alt`/`href`, nesting
- [x] Do **not** touch `header.php` or `footer.php`

## assignment.md

- [x] English; title, 3–5 sentence intro (four files lost their styling, one part per student, Bootstrap 5.3 already loaded, screenshot is the target)
- [x] General rules: Bootstrap classes only (no custom CSS, `<style>`, `style`); keep `htmlspecialchars`; don't change PHP logic; edit only your own file
- [x] Student 1 (hero), 2 (layout and grid), 3 (product card), 4 (product detail) sections, each with: Task, URL, File to edit + "Do not modify any other file.", Bootstrap docs links, embedded screenshot
- [x] Task texts describe the look and name the Bootstrap features from the plan, **without** exact class strings
- [x] Doc links per the plan, all `https://getbootstrap.com/docs/5.3/...`
- [x] Image links `screenshots/student-N-....png` match the files exactly
- [x] No Git workflow, setup, grading or deadline sections

## Verify

- [x] `grep -n 'class=' ` on the 4 student files → nothing
- [x] `git diff --word-diff` on the 4 files → only `class` removals
- [x] `/` and `/hot-sauces/1` → 200, all data shown, no PHP warnings/notices/errors; unstyled except navbar and footer
- [x] `assignment.md` contains no class strings (e.g. `row-cols-`, `text-bg-danger`, `display-5`)
- [x] All 4 image links resolve
- [x] `git status`: only `assignment.md`, `screenshots/`, the 4 student files and the spec folder changed
