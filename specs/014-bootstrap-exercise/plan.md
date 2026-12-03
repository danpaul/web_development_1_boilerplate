# Plan: Bootstrap exercise

Spec: [./spec.md](./spec.md)

Capture four cropped desktop screenshots of the styled Hot Sauce demo, then remove every `class` attribute from the four student files and write `assignment.md` (English) with an intro, general rules and one section per student.

## Technical context

- Site runs with `docker compose up` at `http://localhost`; `GET /` → `hot-sauces/index.php`, `GET /hot-sauces/1` → `hot-sauces/show.php` (Spaarne Inferno).
- Bootstrap 5.3.9 CSS/JS is loaded only in `partials/header.php` / `partials/footer.php` (jsDelivr). These keep all their classes, so the navbar and footer stay styled.
- Student files and their current classes:
  - `app/src/Views/partials/hero.php` (`@var HeroViewModel $hero`): `section` `text-center mb-5`; `img` `img-fluid rounded shadow mb-4`; `h1` `display-5 fw-bold`; `p` `lead text-body-secondary`.
  - `app/src/Views/hot-sauces/index.php` (`@var HotSaucesViewModel $model`): `main` `container py-4`; `h2` `mb-4`; grid `row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4`; each item `col`.
  - `app/src/Views/partials/hot-sauce-card.php` (`@var HotSauce $hotSauce`): `card h-100 shadow-sm`; `card-img-top bg-light p-3`; `card-body`; `card-title h5`; link `stretched-link text-decoration-none text-reset`; `card-text text-body-secondary`; `card-footer d-flex justify-content-between align-items-center`; `badge text-bg-danger`; price `fw-bold`.
  - `app/src/Views/hot-sauces/show.php` (`@var HotSauceViewModel $model`): `main` `container py-4`; back link `btn btn-outline-secondary mb-4`; `row g-5 align-items-center`; `col-md-5` / `col-md-7`; image `img-fluid rounded bg-light p-4`; `h1` `display-5 fw-bold`; flavour `lead text-body-secondary`; tagline `fst-italic`; badge `badge text-bg-danger fs-6`; price `fs-3 fw-bold`.
- These class lists are for the implementer only; `assignment.md` must **not** contain them as class strings.
- Node and Chrome are installed on the host. Playwright is not in the repo and must not be added.

## Target structure

Add:
- `assignment.md` (repo root)
- `screenshots/student-1-hero.png`
- `screenshots/student-2-layout.png`
- `screenshots/student-3-card.png`
- `screenshots/student-4-detail.png`

Change (remove `class` attributes only):
- `app/src/Views/partials/hero.php`
- `app/src/Views/hot-sauces/index.php`
- `app/src/Views/partials/hot-sauce-card.php`
- `app/src/Views/hot-sauces/show.php`

Unchanged: everything else, incl. `header.php`, `footer.php`, `package.json` (none is added), `.gitignore`.

## Screenshots (before stripping)

- Throwaway script in the scratchpad: `npm init -y && npm i playwright-core`, then a `shoot.js` run with `node`. Nothing is written to the repo except the PNGs.
- `chromium.launch({ channel: 'chrome' })` (installed Chrome), viewport `1280×800`, `deviceScaleFactor: 1`, `page.goto(url, { waitUntil: 'networkidle' })` so the CDN CSS and images are loaded.
- Output paths are absolute: `C:/Code/web_development_1_boilerplate/screenshots/<file>.png`.

| File | URL | Capture |
|------|-----|---------|
| `student-1-hero.png` | `/` | `page.locator('main > section').first().screenshot()` (hero section) |
| `student-2-layout.png` | `/` | `page.screenshot({ fullPage: true })` |
| `student-3-card.png` | `/` | `page.locator('.card').first().screenshot()` (Spaarne Inferno) |
| `student-4-detail.png` | `/hot-sauces/1` | `page.locator('main').screenshot()` |

- Open each PNG to check it shows the styled part (not blank, not unstyled).

## Stripping classes

- In each of the 4 files remove every match of the regex `\s+class="[^"]*"` (the attribute plus its leading whitespace). Nothing else changes.
- In `hot-sauce-card.php` the link's `class` sits on its own line; removing it joins `href="..."` and `><?= ...` onto one line. That is acceptable.
- Keep DocBlocks, PHP, `htmlspecialchars` calls, `require`s, `src`/`alt`/`href` attributes and element nesting exactly as is.
- Check with `git diff --word-diff`: only `class="..."` removals appear.

## assignment.md

English, Markdown, image and file links relative to the repo root. Structure:

```markdown
# Bootstrap exercise: Polderpit Hot Sauce Co.

<intro: 3–5 sentences — the Hot Sauce demo site has lost its styling in four files;
each team member restores one part using Bootstrap 5.3 (already loaded via the header/footer);
the screenshot shows the target; header and footer are already styled.>

## General rules
- Style only with Bootstrap classes. No custom CSS files, `<style>` blocks or `style` attributes.
- Keep all `htmlspecialchars` escaping.
- Don't change PHP logic (variables, loops, `require`s).
- Edit only your own file.

## Student 1: Landing page hero
## Student 2: Landing page layout and grid
## Student 3: Product card
## Student 4: Product detail view
```

Each student section has, in this order:
1. **Task**: what the part should look like, naming the Bootstrap features (no class strings).
2. **URL**: as a code span.
3. **File to edit**: path as a code span, followed by "Do not modify any other file."
4. **Bootstrap docs**: bullet list of links.
5. **Target**: `![Student N target](screenshots/student-N-....png)`.

Content per student:

- **Student 1 — hero** (`app/src/Views/partials/hero.php`, `http://localhost/`)
  - Look: centred section with space below; responsive image with rounded corners and a shadow, space under it; big bold headline (display heading); intro as lead text in a muted colour.
  - Features: text alignment, spacing, responsive images, border radius, shadows, display headings, font weight, lead, text colour.
  - Docs: `/content/typography/`, `/content/images/`, `/utilities/text/`, `/utilities/spacing/`, `/utilities/borders/`, `/utilities/shadows/`, `/utilities/colors/`.
- **Student 2 — layout and grid** (`app/src/Views/hot-sauces/index.php`, `http://localhost/`)
  - Look: content in a centred container with vertical padding; "Our sauces" heading with space below; cards in a grid of 1 column on phones, 2 on small screens, 4 on large screens, with gutters between them. Note: hero and card styling belong to Students 1 and 3.
  - Features: container, grid row/columns, row columns (`row-cols`), breakpoints, gutters, spacing.
  - Docs: `/layout/containers/`, `/layout/breakpoints/`, `/layout/grid/`, `/layout/gutters/`, `/utilities/spacing/`.
- **Student 3 — product card** (`app/src/Views/partials/hot-sauce-card.php`, `http://localhost/`)
  - Look: card with a subtle shadow that fills its grid cell's full height; bottle image on top on a light background with padding; name as a small title whose link has no underline, inherits the text colour and makes the whole card clickable; muted flavour text; card footer with the heat badge (red) on the left and the bold price on the right, vertically centred.
  - Features: card (image, body, title, text, footer), sizing, shadows, background colour, padding, stretched link, link/text utilities, badge, flex (justify/align), font weight.
  - Docs: `/components/card/`, `/components/badge/`, `/helpers/stretched-link/`, `/utilities/flex/`, `/utilities/sizing/`, `/utilities/shadows/`, `/utilities/background/`, `/utilities/text/`, `/utilities/colors/`.
- **Student 4 — product detail** (`app/src/Views/hot-sauces/show.php`, `http://localhost/hot-sauces/1`)
  - Look: centred container with vertical padding; "Back to all sauces" as an outlined grey button with space below; from medium screens two columns (image about 5/12, details about 7/12) with large gutters and vertically centred; responsive rounded image on a light padded background; name as big bold display heading; flavour as muted lead text; tagline in italics; larger red heat badge; large bold price.
  - Features: container, buttons, grid with breakpoint columns, gutters, flex alignment, responsive images, display headings, lead, font style/size/weight, badge, background, spacing.
  - Docs: `/layout/containers/`, `/components/buttons/`, `/layout/grid/`, `/layout/gutters/`, `/utilities/flex/`, `/content/images/`, `/content/typography/`, `/utilities/text/`, `/components/badge/`, `/utilities/spacing/`.
- All doc links are absolute: `https://getbootstrap.com/docs/5.3/...`.
- No Git workflow, setup, grading or deadline sections.

## Implementation order

1. Confirm the site is running and styled at `/` and `/hot-sauces/1`.
2. Capture the 4 screenshots (Playwright in the scratchpad) into `screenshots/`; check each image.
3. Strip `class` attributes from the 4 student files; check `git diff --word-diff`.
4. Write `assignment.md`.
5. Verify (below).

## Verification

- `grep -n 'class=' <4 student files>` → no output.
- `git diff --word-diff` on the 4 files shows only `class="..."` removals; DocBlocks present.
- `curl -s http://localhost/` and `curl -s http://localhost/hot-sauces/1` → 200; hero headline, 8 sauce names, prices and heat badges / detail name, flavour, tagline, heat, price, description present; no `Warning`, `Notice`, `Deprecated` or `Fatal`.
- Browser: both pages unstyled except the dark navbar and footer.
- Each `screenshots/...png` referenced in `assignment.md` exists (paths match exactly).
- `assignment.md` contains no class strings from the lists above (e.g. grep for `row-cols-`, `text-bg-danger`, `display-5`, `stretched-link"`), and has no Git/setup/grading/deadline sections.
- `git status`: only `assignment.md`, `screenshots/`, the 4 student files (and this spec folder) changed; no `package.json`/`node_modules` in the repo.

## Out of scope

- Any other view or code change (`header.php`, `footer.php`, controllers, view models, data)
- A solution branch or answer key
- Mobile screenshots; Playwright or any Node tooling in the repo
- Git workflow, setup, grading or deadline instructions
