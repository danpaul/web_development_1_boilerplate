## Goal

Create a Bootstrap exercise for a team of 4 second-year IT students in a Web Development 1 course. Each student restyles one part of the Hot Sauce demo site with Bootstrap, working in their own file. The instructions are in `assignment.md` in the repo root, and the four student files have their Bootstrap classes removed.

## Requirements

- The exercise is split into 4 sub-assignments, one per student, each with its own file so there are no code conflicts:
  - Student 1, landing page hero: `app/src/Views/partials/hero.php`, URL `http://localhost/`
  - Student 2, landing page layout and grid: `app/src/Views/hot-sauces/index.php`, URL `http://localhost/`
  - Student 3, product card: `app/src/Views/partials/hot-sauce-card.php`, URL `http://localhost/`
  - Student 4, product detail view: `app/src/Views/hot-sauces/show.php`, URL `http://localhost/hot-sauces/1`
- Before stripping, capture desktop-width (about 1280px) screenshots of the current styled site, one per sub-assignment showing that student's part, and save them as PNGs in a root-level `screenshots/` folder.
- Strip Bootstrap from the 4 student files by removing every `class` attribute. Keep the HTML structure, PHP logic, `htmlspecialchars` escaping, and `require`s of the header, footer and partials unchanged.
- Each of the 4 student files keeps a `/** @var ... */` DocBlock stating its incoming data (`HeroViewModel $hero`, `HotSaucesViewModel $model`, `HotSauce $hotSauce`, `HotSauceViewModel $model`). These already exist; keep them.
- Leave `header.php` and `footer.php` unchanged, including the pinned Bootstrap 5.3.9 jsDelivr CSS and JS links.
- `assignment.md` (repo root) contains:
  - A short introduction to the exercise.
  - General rules: style only with Bootstrap classes, with no custom CSS, `<style>` blocks or `style` attributes; keep `htmlspecialchars` escaping; don't change PHP logic; edit only your own file.
  - One section per student (Student 1–4) with:
    - a description of the task that describes the desired look and names the relevant Bootstrap components or utilities (e.g. card, badge, stretched-link, row-cols, display headings) without giving exact class strings
    - the URL to load
    - links to the relevant Bootstrap 5.3 documentation pages (getbootstrap.com/docs/5.3)
    - the screenshot from `screenshots/` embedded as an image
    - the file to edit and a note not to modify any other file
- `assignment.md` has no Git workflow, setup steps, grading or deadline sections.

## Acceptance Criteria

- `assignment.md` exists in the repo root with the introduction, general rules and 4 student sections, each with a task description naming Bootstrap features, URL, Bootstrap 5.3 doc links, embedded screenshot, file to edit and a do-not-modify note.
- `screenshots/` contains one desktop-width PNG per student, taken from the styled site, and each image link in `assignment.md` resolves.
- `hero.php`, `index.php`, `hot-sauce-card.php` and `show.php` contain no `class` attributes; otherwise their markup, PHP and DocBlocks are unchanged.
- `http://localhost/` and `http://localhost/hot-sauces/1` still render all data without errors, unstyled except for the header and footer.
- `header.php`, `footer.php` and all other files outside `assignment.md`, `screenshots/` and the 4 student files are unchanged.

## Out of Scope

- any other view or code changes
