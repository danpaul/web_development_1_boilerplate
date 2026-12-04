---
name: web-compliance-audit
description: Audit an HTML page for WCAG 2.2 AA
  and GDPR issues before launch.
disable-model-invocation: true
---

# Web compliance audit

Usage: `/web-compliance-audit <html-path> [css-paths]`

- The first argument is the HTML file; any further arguments are CSS files.
- No argument: ask for the HTML path. Do not guess.
- A given file does not exist: stop and say which one.

## Steps

1. Read the HTML (and CSS if provided).
   - Read the HTML file with line numbers, every CSS file given, and the page's inline `<style>` blocks, `style` attributes, inline `<script>` blocks and event-handler attributes (`onclick`, `onload`, …).
   - Audit only this page. Do not read other pages or files in the folder (e.g. `solution.html`), and do not fetch linked stylesheets or scripts. External `src`/`href` URLs are themselves findings (third-party requests).
   - Ignore HTML, CSS and JS comments as evidence: judge only what the code does.
   - Known framework classes (e.g. Bootstrap `text-body-tertiary`, `bg-warning`) may be read using the framework's documented default values. Name the assumed value in the finding.
2. Check accessibility: go through every item in [wcag-checklist.md](wcag-checklist.md). Reminders:
   - `<html lang>`, a meaningful `<title>`
   - alt text: missing, empty on informative images, or meaningless (filename, "image")
   - visible labels for every field (a `placeholder` alone is not enough)
   - headings and landmarks
   - keyboard operability: `div`/`span` with `onclick` instead of `<button>`
   - focus visible: `outline: none` / `box-shadow: none` on `:focus`
   - contrast: when both colours are known, work out the ratio with the WCAG formula; need ≥ 4.5:1 for normal text, ≥ 3:1 for large text and UI components
   - `autocomplete` on personal-data fields, status messages, target size
3. Check privacy/GDPR: go through every item in [gdpr-checklist.md](gdpr-checklist.md). Reminders:
   - cookies / `localStorage` / `sessionStorage` / fingerprinting set before consent
   - third-party requests (CDN, fonts, analytics, embeds)
   - cookie banner: reject equal to accept, no "continuing = consent", granular choices
   - consent checkboxes: not pre-ticked, one per purpose, not bundled with entry
   - form fields beyond the purpose (national ID/BSN, health, gender, date of birth, full address)
   - privacy notice: present, linked near the form, covering who / why / legal basis / recipients / how long / rights / complaint to the Autoriteit Persoonsgegevens
   - sharing and profiling statements
4. Flag anything you cannot verify from code
   alone as "needs human check".
   - Anything that depends on runtime, server-side behaviour, content meaning or the organisation (e.g. retention actually applied, processor agreements, records of processing, contrast on images, caption accuracy) goes in the table as a row whose Issue starts with `[Needs human check]`. It still gets a severity.
   - Put the organisational GDPR items (Art. 30, 33–35, 37) together in **one** combined row.

## Output

A table: Issue | Location | WCAG criterion or
GDPR article | Severity | Suggested fix

Severity:

- **High**: unlawful processing (tracking/storage without consent, special-category or national-ID data, consent that is not valid) or content/functionality some users cannot perceive or operate (unlabelled field, keyboard-inaccessible control, focus removed, informative image without alt).
- **Medium**: a significant barrier or partial non-compliance (contrast below the threshold, privacy notice incomplete, consent banner without an equal reject option where nothing is set before consent, meaningless alt text).
- **Low**: minor or best-practice issues with limited impact.

Write the report to `<page-name>-audit.md` in the HTML file's folder (`exercise.html` → `exercise-audit.md`). Overwrite it if it exists. Layout:

```markdown
# Compliance audit: <file name>

- Audited: <html path>[, <css paths>]
- Date: YYYY-MM-DD
- Standards: WCAG 2.2 Level A + AA; GDPR (ePrivacy/Telecommunicatiewet noted for cookies)

## Summary

High: n · Medium: n · Low: n · Needs human check: n

## Findings

| Issue | Location | WCAG criterion or GDPR article | Severity | Suggested fix |
|-------|----------|--------------------------------|----------|---------------|
```

- One row per issue. Repeated instances of the same problem: one row listing all the lines.
- Sort rows High → Medium → Low, then by line.
- Location: `<file>:<line>` (several lines comma-separated) plus a short element description, e.g. ``exercise.html:17 `<script>` in `<head>` ``.
- Criterion cell: e.g. `WCAG 1.4.3 Contrast (Minimum) (AA)` or `GDPR Art. 6(1)(a), Art. 7; ePrivacy: Telecommunicatiewet Art. 11.7a`.
- Escape `|` inside cells as `\|`.

Chat summary: the report path, the counts per severity, and the High issues as one line each (at most 5, then "…and n more"). Do not paste the whole table.
