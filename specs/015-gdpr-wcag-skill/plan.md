# Plan: GDPR/WCAG compliance audit skill

Spec: [./spec.md](./spec.md)

Add a user-invoked `web-compliance-audit` skill (`SKILL.md` + `wcag-checklist.md` + `gdpr-checklist.md`), mirrored in `.agents/skills/` and `.claude/skills/`. It audits one HTML page (plus any CSS files given) and writes `<page-name>-audit.md` next to the page. Verify it against `exercise.html`, then delete the generated report.

## Technical context

- Existing skills (`spec-init`, `spec-grill-me`, `spec-plan`, `spec-execute`) are identical in `.agents/skills/` and `.claude/skills/` (`diff -r` is empty). Frontmatter style: `name`, `description`, `disable-model-invocation: true`.
- `skills-lock.json` lists only the 4 spec skills from `danpaul/agent_skills_sdd`. It stays unchanged.
- `AGENTS.md` project structure currently says: "`.agents/skills/`, `.claude/skills/`: spec workflow skills".
- Test page: `app/public/gdpr-wcag/exercise.html`. It has an inline `<style>` (`*:focus { outline: none !important; box-shadow: none !important; }`), a `<head>` script that sets the `pp_uid` / `pp_ad_profile` cookies (2-year `max-age`) and the `pp_fingerprint` localStorage entry, links local Bootstrap 5.3.9 CSS, and has an opening HTML comment that hints at the answers.
- `solution.html` labels the 10 fixes: 1 tracking before consent, 2 equal Accept/Reject, 3 no pre-ticked consent, 4 data minimisation, 5 privacy notice (GDPR); 6 alt text, 7 contrast, 8 visible labels, 9 real button, 10 focus outline (WCAG). The skill must never read it. The implementer uses it only to check the result.
- Checklist sources (fetch them while writing, with the `web-fetch` agent):
  - https://www.w3.org/WAI/WCAG22/quickref/ (filter: Level A + AA)
  - https://business.gov.nl/running-your-business/legal-matters/how-to-comply-with-gdpr-rules-checklist

## Target structure

Add (identical in both locations):
- `.agents/skills/web-compliance-audit/SKILL.md`
- `.agents/skills/web-compliance-audit/wcag-checklist.md`
- `.agents/skills/web-compliance-audit/gdpr-checklist.md`
- `.claude/skills/web-compliance-audit/SKILL.md`
- `.claude/skills/web-compliance-audit/wcag-checklist.md`
- `.claude/skills/web-compliance-audit/gdpr-checklist.md`

Change:
- `AGENTS.md`: one line (see below)

Unchanged: `skills-lock.json`, `exercise.html`, `solution.html`, the spec skills.

Temporary (generated during verification, then deleted): `app/public/gdpr-wcag/exercise-audit.md`

## SKILL.md

Keep the template's frontmatter, heading, numbered steps and Output section. Add `disable-model-invocation: true`, fill in steps 2 and 3, and add short sub-bullets where the template leaves room:

```markdown
---
name: web-compliance-audit
description: Audit an HTML page for WCAG 2.2 AA
  and GDPR issues before launch.
disable-model-invocation: true
---

# Web compliance audit

Usage: `/web-compliance-audit <html-path> [css-paths]`

## Steps

1. Read the HTML (and CSS if provided).
   - ...
2. Check accessibility: ... (against wcag-checklist.md)
3. Check privacy/GDPR: ... (against gdpr-checklist.md)
4. Flag anything you cannot verify from code
   alone as "needs human check".

## Output

A table: Issue | Location | WCAG criterion or
GDPR article | Severity | Suggested fix
```

Content to put in it:

- **Arguments**: the first argument is the HTML path; the rest are CSS paths. No argument → ask for the HTML path. A file that does not exist → stop and say so.
- **Step 1 (scope)**:
  - Read the HTML file with line numbers, any CSS files given, and the page's inline `<style>`, `style` attributes, inline `<script>` and event-handler attributes.
  - Do not read other pages (e.g. `solution.html`, other files in the folder), and do not fetch linked stylesheets or scripts. External `src`/`href` URLs are themselves findings (third-party requests).
  - Ignore HTML/CSS/JS comments as evidence: judge only what the code does.
  - Known framework classes (e.g. Bootstrap `text-body-tertiary`, `bg-warning`) may be read using the framework's documented default values. Name the assumed value in the finding.
- **Step 2 (accessibility)**: go through every item in [wcag-checklist.md](wcag-checklist.md). Short reminder list: `lang`, title, alt text (missing, empty on informative images, filename/"image"), visible labels (placeholder alone is not enough), headings and landmarks, keyboard operability (`div`/`span` with `onclick` instead of `<button>`), focus visible (`outline: none` / `box-shadow: none` on `:focus`), contrast (work out the ratio with the WCAG formula when both colours are known, need ≥ 4.5:1 for normal text, ≥ 3:1 for large text and UI), `autocomplete`, status messages, target size.
- **Step 3 (privacy)**: go through every item in [gdpr-checklist.md](gdpr-checklist.md). Short reminder list: cookies / `localStorage` / `sessionStorage` / fingerprinting set before consent, third-party requests (CDN, fonts, analytics, embeds), cookie banner (reject equal to accept, no "continuing = consent", granular), consent checkboxes (not pre-ticked, one per purpose, not bundled with entry), form fields beyond the purpose (national ID/BSN, health, gender, date of birth, full address), privacy notice (present, linked near the form, who/why/legal basis/recipients/how long/rights/complaint to the Autoriteit Persoonsgegevens), sharing and profiling statements.
- **Step 4 (needs human check)**: anything that depends on runtime, server-side behaviour, content meaning or the organisation (e.g. retention actually applied, processor agreements, records of processing, contrast on images, caption accuracy) goes in the table as a row whose Issue starts with `[Needs human check]`. It still gets a severity. Put the organisational GDPR items (Art. 30, 33–35, 37) together in **one** combined row.
- **Severity rubric** (in SKILL.md, under Output):
  - **High**: unlawful processing (tracking/storage without consent, special-category or national-ID data, consent that is not valid) or content/functionality some users cannot perceive or operate (unlabelled field, keyboard-inaccessible control, focus removed, informative image without alt).
  - **Medium**: a significant barrier or partial non-compliance (contrast below the threshold, privacy notice incomplete, consent banner without an equal reject option where nothing is set before consent, meaningless alt text).
  - **Low**: minor or best-practice issues with limited impact.
- **Output**:
  - Write `<page-name>-audit.md` in the HTML file's folder (`exercise.html` → `exercise-audit.md`). Overwrite it if it exists.
  - Report layout:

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

  - One row per issue (repeated instances of the same problem: one row listing all the lines). Sort rows High → Medium → Low, then by line.
  - Location: `<file>:<line>` (several lines comma-separated) plus a short element description, e.g. ``exercise.html:17 `<script>` in `<head>` ``.
  - Criterion cell: `WCAG 1.4.3 Contrast (Minimum) (AA)` or `GDPR Art. 6(1)(a), Art. 7; ePrivacy: Telecommunicatiewet Art. 11.7a`.
  - Escape `|` inside cells as `\|`.
  - Chat summary: the report path, the counts per severity, and the High issues as one line each (at most 5, then "…and n more"). Do not paste the whole table.

## wcag-checklist.md

- Title, the source link (quickref, filtered to A + AA), and the rule: "only criteria that can at least partly be checked from HTML/CSS/JS of a single page".
- Grouped by principle (Perceivable, Operable, Understandable, Robust). One table per group: `| SC | Name | Level | What to check in code |`. Mark "needs human check" in the last column where the code shows only part of the answer.
- Include (verify the names/levels against the quickref): 1.1.1 A; 1.2.1, 1.2.2, 1.2.3 A, 1.2.5 AA (only if `<audio>`/`<video>`/embeds are present: check for `<track>`/transcript, needs human check); 1.3.1, 1.3.2, 1.3.3 A; 1.3.4, 1.3.5 AA; 1.4.1, 1.4.2 A; 1.4.3, 1.4.4, 1.4.5, 1.4.10, 1.4.11, 1.4.12, 1.4.13 AA; 2.1.1, 2.1.2, 2.1.4 A; 2.2.1, 2.2.2, 2.3.1 A; 2.4.1, 2.4.2, 2.4.3, 2.4.4 A; 2.4.6, 2.4.7, 2.4.11 AA; 2.5.1, 2.5.2, 2.5.3, 2.5.4 A; 2.5.7, 2.5.8 AA; 3.1.1 A; 3.1.2 AA; 3.2.1, 3.2.2 A; 3.3.1, 3.3.2, 3.3.7 A; 3.3.3, 3.3.4, 3.3.8 AA; 4.1.2 A; 4.1.3 AA.
- Leave out (state this in one line at the end): criteria that need several pages (2.4.5, 3.2.3, 3.2.4, 3.2.6), Level AAA, and 4.1.1 (removed in WCAG 2.2).

## gdpr-checklist.md

- Title, the source link (business.gov.nl checklist), and a note that the ePrivacy rules (Dutch Telecommunicatiewet Art. 11.7a) apply alongside the GDPR for cookies and similar techniques.
- One table: `| # | Check | What to look for in code | GDPR article(s) | Code-verifiable? |` (Yes / Partly / Needs human check). **Every** row cites at least one GDPR article.
- Items, grouped under the business.gov.nl checklist headings they belong to:
  1. Legal basis for each purpose — Art. 6(1)
  2. Data minimisation: form fields only what the purpose needs — Art. 5(1)(c), Art. 25(2)
  3. Special-category data (health, etc.) — Art. 9
  4. National identification number (BSN) — Art. 87 (UAVG Art. 46: only where the law requires it)
  5. Valid consent: no pre-ticked boxes, one per purpose, informed — Art. 4(11), Art. 7, Recital 32
  6. Consent not a condition of the service/entry — Art. 7(4)
  7. Withdrawing consent as easy as giving it — Art. 7(3)
  8. Privacy notice at the point of collection (controller and contact, purposes, legal basis, recipients, retention, rights, complaint to the AP, transfers) — Art. 12, Art. 13
  9. Data subject rights can be exercised — Art. 12, Art. 15–22 (needs human check)
  10. Sharing with partners/third parties disclosed and lawful — Art. 6, Art. 13(1)(e), Art. 28
  11. Third-party requests (CDNs, fonts, analytics, embeds) send IP addresses; transfers outside the EU — Art. 6, Art. 44–46
  12. Cookies / localStorage / fingerprinting only after consent (except strictly necessary) — Art. 6(1)(a), Art. 7; ePrivacy: Telecommunicatiewet Art. 11.7a
  13. Cookie banner: reject as easy as accept, no consent by continuing to browse, granular choices — Art. 4(11), Art. 7(3); ePrivacy: Telecommunicatiewet Art. 11.7a
  14. Storage limitation: cookie/storage lifetimes and retention stated and proportionate — Art. 5(1)(e), Art. 13(2)(a)
  15. Profiling / personalised advertising — Art. 6(1)(a), Art. 21, Art. 22
  16. Security: HTTPS form action, no personal data in GET URLs, no personal data in `localStorage` — Art. 25, Art. 32
  17. Children's data — Art. 8 (needs human check)
  18. Organisational: records of processing, data breach procedure, DPIA, DPO — Art. 30, Art. 33–34, Art. 35, Art. 37 (needs human check, one combined report row)

## AGENTS.md

Replace the bullet
"- `.agents/skills/`, `.claude/skills/`: spec workflow skills"
with
"- `.agents/skills/`, `.claude/skills/`: spec workflow skills and `web-compliance-audit` (user-invoked WCAG 2.2 AA / GDPR page audit: `/web-compliance-audit <html-path> [css-paths]`; not in `skills-lock.json`)".

## Implementation order

1. Fetch both source pages (`web-fetch` agent) and check the criterion list and checklist headings above against them.
2. Write `wcag-checklist.md` and `gdpr-checklist.md` in `.claude/skills/web-compliance-audit/`.
3. Write `SKILL.md` in the same folder.
4. Copy the folder to `.agents/skills/web-compliance-audit/`.
5. Update the `AGENTS.md` line.
6. Verify (below), then delete `exercise-audit.md`.

## Verification

- `diff -r .agents/skills/web-compliance-audit .claude/skills/web-compliance-audit` → no output.
- `git diff skills-lock.json` → no output.
- `SKILL.md` frontmatter: `name: web-compliance-audit`, the template's description, `disable-model-invocation: true`. The steps match the template (1–4) and link both checklists.
- Every row in `gdpr-checklist.md` has `Art.` in its GDPR article(s) column. Every row in `wcag-checklist.md` has an SC number and a level of A or AA.
- Acceptance run: the skill is user-invoked only (`disable-model-invocation`), so ask the user to run `/web-compliance-audit app/public/gdpr-wcag/exercise.html`, ideally in a fresh session. Check that:
  - `app/public/gdpr-wcag/exercise-audit.md` exists with the header, summary and 5-column table, and that the chat showed a short summary.
  - The table covers all 10 problems with location, criterion/article, severity and fix: tracking cookies/localStorage before consent; banner without an equal reject; pre-ticked consent boxes; excessive form data (BSN, medical, gender, …); missing privacy notice; low contrast; missing/meaningless alt; fields without visible labels; `div` used as the submit button; focus outline removed.
  - The report does not mention `solution.html` or quote the HTML comment.
- Delete `app/public/gdpr-wcag/exercise-audit.md`. `git status` then shows only the 2 skill folders, `AGENTS.md` and this spec folder.

## Out of scope

- Fixing the audited page's issues; changing `exercise.html` or `solution.html`
- Adding the skill to `skills-lock.json`
- Standards or checks beyond WCAG 2.2 A/AA and GDPR (ePrivacy only noted on cookie items); Level AAA
- Automated tooling (axe, Lighthouse, scripts) inside the skill
- Committing a sample `exercise-audit.md`
