# Bootstrap exercise: Polderpit Hot Sauce Co.

After last week's landing page, Polderpit sold out at the Dutch Hot Sauce Convention. With the profits they hired a developer team to build a real site: an overview of all sauces and a detail page for each one. The developers finished the backend, but the founders discovered AI coding tools and kept pushing generated "improvements" straight to `main`. The last one, "✨ AI cleaned up HTML", stripped every Bootstrap class from four view files. The developers quit.

The backend still works, but the site has lost its styling. Your team of four restores the look of the site, with each team member taking care of one part in their own file. Bootstrap 5.3 is already loaded through the shared header and footer, so you only need to add the right classes to the HTML. The navbar and footer are already styled and stay as they are. For each part, the screenshot below shows the target: make your part look as close to it as you can.

## Getting started

1. In the boilerplate repo ([github.com/danpaul/web_development_1_boilerplate](https://github.com/danpaul/web_development_1_boilerplate)), run `git fetch` and switch to the `bootstrap_hot_sauce_exercise` branch.
2. Run `docker compose up`.
3. Open `http://localhost/` (landing page) and `http://localhost/hot-sauces/1` (detail page).

## No AI this time

An AI tool could add these classes in seconds, and that is how Polderpit ended up here. Don't use AI for this exercise. Use it as a chance to get to know the Bootstrap docs: each part below links the pages you need, and DevTools shows you what each class does. Knowing the docs is what lets you judge, and fix, what a tool produces later.

## General rules

- No AI tools. Find the classes in the linked Bootstrap docs.
- Style only with Bootstrap classes. No custom CSS files, `<style>` blocks or `style` attributes.
- Keep all `htmlspecialchars` escaping.
- Don't change PHP logic (variables, loops, `require`s).
- Edit only your own file.

## Student 1: Landing page hero

**Task:** Style the hero at the top of the landing page. The whole section is centred and has some space below it. The photo is responsive, has rounded corners and a shadow, and has space underneath it. The headline is a big, bold display heading. The intro sentence below it is lead text in a muted colour. Use text alignment, spacing, responsive images, border radius, shadows, display headings, font weight, lead text and text colour utilities.

**URL:** `http://localhost/`

**File to edit:** `app/src/Views/partials/hero.php`. Do not modify any other file.

**Bootstrap docs:**

- [Typography](https://getbootstrap.com/docs/5.3/content/typography/)
- [Images](https://getbootstrap.com/docs/5.3/content/images/)
- [Text](https://getbootstrap.com/docs/5.3/utilities/text/)
- [Spacing](https://getbootstrap.com/docs/5.3/utilities/spacing/)
- [Borders](https://getbootstrap.com/docs/5.3/utilities/borders/)
- [Shadows](https://getbootstrap.com/docs/5.3/utilities/shadows/)
- [Colors](https://getbootstrap.com/docs/5.3/utilities/colors/)

**Target:**

![Student 1 target](screenshots/student-1-hero.png)

## Student 2: Landing page layout and grid

**Task:** Style the layout of the landing page. All content sits in a centred container with vertical padding. The "Our sauces" heading has space below it. The sauce cards are laid out in a grid: 1 column on phones, 2 columns on small screens and 4 columns on large screens, with gutters between the cards. Use the container, the grid with rows and columns, row columns (`row-cols`), breakpoints, gutters and spacing utilities. Note: the styling of the hero and of the cards themselves belongs to Students 1 and 3.

**URL:** `http://localhost/`

**File to edit:** `app/src/Views/hot-sauces/index.php`. Do not modify any other file.

**Bootstrap docs:**

- [Containers](https://getbootstrap.com/docs/5.3/layout/containers/)
- [Breakpoints](https://getbootstrap.com/docs/5.3/layout/breakpoints/)
- [Grid system](https://getbootstrap.com/docs/5.3/layout/grid/)
- [Gutters](https://getbootstrap.com/docs/5.3/layout/gutters/)
- [Spacing](https://getbootstrap.com/docs/5.3/utilities/spacing/)

**Target:**

![Student 2 target](screenshots/student-2-layout.png)

## Student 3: Product card

**Task:** Style the product card that is shown for every sauce. The card has a subtle shadow and fills the full height of its grid cell. The bottle image sits on top of the card, on a light background with padding. The sauce name is a small card title; its link has no underline, inherits the text colour and makes the whole card clickable. The flavour text is muted. The card footer shows the heat badge (red) on the left and the bold price on the right, vertically centred. Use the card component (image, body, title, text and footer), sizing, shadows, background colour, padding, stretched link, link and text utilities, the badge component, flex (justify and align) and font weight.

**URL:** `http://localhost/`

**File to edit:** `app/src/Views/partials/hot-sauce-card.php`. Do not modify any other file.

**Bootstrap docs:**

- [Cards](https://getbootstrap.com/docs/5.3/components/card/)
- [Badges](https://getbootstrap.com/docs/5.3/components/badge/)
- [Stretched link](https://getbootstrap.com/docs/5.3/helpers/stretched-link/)
- [Flex](https://getbootstrap.com/docs/5.3/utilities/flex/)
- [Sizing](https://getbootstrap.com/docs/5.3/utilities/sizing/)
- [Shadows](https://getbootstrap.com/docs/5.3/utilities/shadows/)
- [Background](https://getbootstrap.com/docs/5.3/utilities/background/)
- [Text](https://getbootstrap.com/docs/5.3/utilities/text/)
- [Colors](https://getbootstrap.com/docs/5.3/utilities/colors/)

**Target:**

![Student 3 target](screenshots/student-3-card.png)

## Student 4: Product detail view

**Task:** Style the detail page of a single sauce. The content sits in a centred container with vertical padding. The "Back to all sauces" link is an outlined grey button with space below it. From medium screens upwards the page has two columns, the image taking about 5/12 of the width and the details about 7/12, with large gutters and vertically centred. The image is responsive and rounded, on a light background with padding. The sauce name is a big, bold display heading; the flavour is muted lead text; the tagline is in italics. The heat badge is red and larger than normal, and the price is large and bold. Use the container, buttons, the grid with breakpoint columns, gutters, flex alignment, responsive images, display headings, lead text, font style, size and weight, the badge component, background and spacing utilities.

**URL:** `http://localhost/hot-sauces/1`

**File to edit:** `app/src/Views/hot-sauces/show.php`. Do not modify any other file.

**Bootstrap docs:**

- [Containers](https://getbootstrap.com/docs/5.3/layout/containers/)
- [Buttons](https://getbootstrap.com/docs/5.3/components/buttons/)
- [Grid system](https://getbootstrap.com/docs/5.3/layout/grid/)
- [Gutters](https://getbootstrap.com/docs/5.3/layout/gutters/)
- [Flex](https://getbootstrap.com/docs/5.3/utilities/flex/)
- [Images](https://getbootstrap.com/docs/5.3/content/images/)
- [Typography](https://getbootstrap.com/docs/5.3/content/typography/)
- [Text](https://getbootstrap.com/docs/5.3/utilities/text/)
- [Badges](https://getbootstrap.com/docs/5.3/components/badge/)
- [Spacing](https://getbootstrap.com/docs/5.3/utilities/spacing/)

**Target:**

![Student 4 target](screenshots/student-4-detail.png)
