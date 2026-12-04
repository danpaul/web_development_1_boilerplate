# WCAG 2.2 checklist (Level A + AA)

Source: [How to Meet WCAG (Quick Reference)](https://www.w3.org/WAI/WCAG22/quickref/), filtered to Level A and AA.

Inclusion rule: only criteria that can at least partly be checked from the HTML/CSS/JS of a single page. "Needs human check" marks criteria where the code gives only part of the answer.

## 1. Perceivable

| SC | Name | Level | What to check in code |
|----|------|-------|-----------------------|
| 1.1.1 | Non-text Content | A | Every `<img>`, `<input type="image">`, `<area>` has `alt`. Informative images have meaningful alt (not empty, not a filename, not "image"/"photo"); decorative images have `alt=""` or are CSS backgrounds. Icon-only buttons/links and `<svg>` have an accessible name. Whether the alt text is accurate: needs human check. |
| 1.2.1 | Audio-only and Video-only (Prerecorded) | A | Only if `<audio>`/`<video>`/media embeds are present: a transcript or text alternative is linked nearby. Its content: needs human check. |
| 1.2.2 | Captions (Prerecorded) | A | Only if `<video>`/embeds are present: `<track kind="captions">` or captions from the embed provider. Caption accuracy: needs human check. |
| 1.2.3 | Audio Description or Media Alternative (Prerecorded) | A | Only if video is present: `<track kind="descriptions">` or a full text alternative. Needs human check. |
| 1.2.5 | Audio Description (Prerecorded) | AA | Only if video is present: audio description track or described version. Needs human check. |
| 1.3.1 | Info and Relationships | A | Real headings (`<h1>`–`<h6>`), lists, tables with `<th>`/`scope`, landmarks (`<header>`, `<nav>`, `<main>`, `<footer>`). Form fields programmatically tied to labels (`<label for>`, wrapping `<label>`, `aria-labelledby`); groups of radios/checkboxes in `<fieldset>` + `<legend>`. No visual-only structure (bold `div` as heading). |
| 1.3.2 | Meaningful Sequence | A | DOM order matches visual order; no CSS (`order`, absolute positioning, `flex-direction: *-reverse`) that changes meaning. Needs human check when layout is complex. |
| 1.3.3 | Sensory Characteristics | A | Instructions don't rely only on shape, colour, size, position or sound ("click the green button", "fields on the right"). |
| 1.3.4 | Orientation | AA | No CSS/JS that locks portrait or landscape (e.g. `@media (orientation)` hiding content, `screen.orientation.lock`). |
| 1.3.5 | Identify Input Purpose | AA | Fields asking for the user's own data (name, email, tel, address, birthday…) have the right `autocomplete` value. |
| 1.4.1 | Use of Color | A | Colour isn't the only way to show info (required fields, errors, links in text without underline, status). |
| 1.4.2 | Audio Control | A | No `autoplay` audio/video with sound longer than 3 s without a pause/stop/mute control. |
| 1.4.3 | Contrast (Minimum) | AA | Text vs background ≥ 4.5:1, large text (≥ 24px, or ≥ 18.66px bold) ≥ 3:1. Compute the ratio with the WCAG relative-luminance formula when both colours are known (CSS or documented framework defaults). Text on images/gradients: needs human check. |
| 1.4.4 | Resize Text | AA | No fixed `px` heights with `overflow: hidden` that clip text; no `maximum-scale=1` / `user-scalable=no` in the viewport meta. |
| 1.4.5 | Images of Text | AA | No images used to show text that could be real text (logos excepted). Needs human check for image content. |
| 1.4.10 | Reflow | AA | Responsive viewport meta; no fixed widths > 320 CSS px that force horizontal scrolling. |
| 1.4.11 | Non-text Contrast | AA | Borders of inputs/buttons, focus indicators and meaningful icons ≥ 3:1 against adjacent colours. |
| 1.4.12 | Text Spacing | AA | No fixed heights or `!important` line-height/letter-spacing that break when text spacing is increased. |
| 1.4.13 | Content on Hover or Focus | AA | Tooltips/popovers shown on hover/focus are dismissible (Esc), hoverable, and persistent. |

## 2. Operable

| SC | Name | Level | What to check in code |
|----|------|-------|-----------------------|
| 2.1.1 | Keyboard | A | Interactive things are native controls (`<button>`, `<a href>`, form fields). `div`/`span` with `onclick` and no `role`, `tabindex="0"` and key handlers fail. No mouse-only handlers (`onmouseover`, `ondblclick`) for essential actions. |
| 2.1.2 | No Keyboard Trap | A | No JS that captures focus without a way out (modal without Esc/close, `onblur` refocusing). |
| 2.1.4 | Character Key Shortcuts | A | Single-key `keydown` shortcuts can be turned off, remapped, or only work on focus. |
| 2.2.1 | Timing Adjustable | A | No `<meta http-equiv="refresh">` or JS timeouts that end a session/redirect without warning and extension. |
| 2.2.2 | Pause, Stop, Hide | A | Carousels, marquees, animations, auto-updating content lasting > 5 s have pause/stop controls; no `<marquee>`/`<blink>`. |
| 2.3.1 | Three Flashes or Below Threshold | A | No CSS/JS animation that flashes more than 3 times per second. Video content: needs human check. |
| 2.4.1 | Bypass Blocks | A | Skip link to `<main>` or proper landmarks/headings when there is repeated navigation. |
| 2.4.2 | Page Titled | A | `<title>` present, not empty, describes the page. |
| 2.4.3 | Focus Order | A | No positive `tabindex`; DOM order is logical; modals move focus in and back. |
| 2.4.4 | Link Purpose (In Context) | A | Link text (or its context/`aria-label`) says where it goes; no bare "click here"/"read more"; links not empty. |
| 2.4.6 | Headings and Labels | AA | Headings and labels describe their topic/purpose (not "Field 1"). Quality of wording: needs human check. |
| 2.4.7 | Focus Visible | AA | No `outline: none`/`outline: 0`/`box-shadow: none` on `:focus` or `*` without a visible replacement (`:focus-visible` style). |
| 2.4.11 | Focus Not Obscured (Minimum) | AA | Sticky/fixed headers, footers or banners (e.g. cookie banner) don't fully cover focused elements. Needs human check. |
| 2.5.1 | Pointer Gestures | A | Multipoint or path-based gestures (pinch, swipe) have a single-pointer alternative. |
| 2.5.2 | Pointer Cancellation | A | Actions run on `click`/`mouseup`, not `mousedown`/`touchstart`. |
| 2.5.3 | Label in Name | A | `aria-label` contains the visible label text (start with it). |
| 2.5.4 | Motion Actuation | A | `devicemotion`/`deviceorientation` actions have a UI alternative and can be disabled. |
| 2.5.7 | Dragging Movements | AA | Drag-and-drop/slider dragging has a single-pointer (click/tap) alternative. |
| 2.5.8 | Target Size (Minimum) | AA | Clickable targets ≥ 24×24 CSS px or enough spacing; watch tiny icon links and `font-size` < 12px links in a row. |

## 3. Understandable

| SC | Name | Level | What to check in code |
|----|------|-------|-----------------------|
| 3.1.1 | Language of Page | A | `<html lang="…">` present and matches the page language. |
| 3.1.2 | Language of Parts | AA | Passages in another language have their own `lang`. |
| 3.2.1 | On Focus | A | No `onfocus` that submits, navigates or opens a new window. |
| 3.2.2 | On Input | A | No `onchange` that submits/navigates without warning (e.g. `<select onchange="this.form.submit()">`). |
| 3.3.1 | Error Identification | A | Validation errors are shown as text and tied to the field (`aria-describedby`, `aria-invalid`), not colour only. Runtime messages: needs human check. |
| 3.3.2 | Labels or Instructions | A | Every field has a visible label (a `placeholder` alone is not enough); required fields and formats are stated. |
| 3.3.3 | Error Suggestion | AA | Error messages say how to fix the input when known. Needs human check if validation is server-side. |
| 3.3.4 | Error Prevention (Legal, Financial, Data) | AA | Forms with legal/financial/data-deleting effects allow review, confirmation or undo. |
| 3.3.7 | Redundant Entry | A | Info already entered in the same process isn't asked again (or is prefilled/selectable). |
| 3.3.8 | Accessible Authentication (Minimum) | AA | Login doesn't block paste or password managers (`onpaste="return false"`, `autocomplete="off"` on password); no cognitive tests without alternative. |

## 4. Robust

| SC | Name | Level | What to check in code |
|----|------|-------|-----------------------|
| 4.1.2 | Name, Role, Value | A | Custom controls have correct `role`, accessible name, and state (`aria-expanded`, `aria-checked`, `aria-pressed`); no invalid ARIA or `aria-hidden` on focusable elements. |
| 4.1.3 | Status Messages | AA | Success/error/loading messages injected by JS are in a live region (`role="status"`, `role="alert"`, `aria-live`). |

Left out: criteria that need several pages (2.4.5, 3.2.3, 3.2.4, 3.2.6), all Level AAA criteria, and 4.1.1 Parsing (obsolete in WCAG 2.2: always satisfied for HTML).
