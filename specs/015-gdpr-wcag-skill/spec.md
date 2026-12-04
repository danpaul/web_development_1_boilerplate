## Goal

Create a `web-compliance-audit` skill that reviews an HTML page (and its CSS, if provided) for WCAG 2.2 AA and GDPR issues before launch, using two separate checklist documents, and writes a formatted report of the issues it finds.

## Requirements

- Create the skill as `web-compliance-audit/SKILL.md` in both `.agents/skills/` and `.claude/skills/` (identical copies). Do not add it to `skills-lock.json`.
- `SKILL.md` follows the template at the end of this section, with the accessibility and privacy steps filled in and `disable-model-invocation: true` added to the frontmatter.
- The skill is user-invoked only and takes the HTML file path as its argument, optionally followed by CSS file paths: `/web-compliance-audit <html-path> [css-paths]`.
- The skill audits only the given page's markup, CSS and scripts. It does not read other pages (e.g. `solution.html`) and ignores comments that hint at answers.
- Create two separate checklist documents inside the skill folder (mirrored in both locations), referenced from `SKILL.md`:
  - `wcag-checklist.md`: based on https://www.w3.org/WAI/WCAG22/quickref/, covering only Level A and AA success criteria that can reasonably be verified from HTML/CSS code, each with its criterion number and level
  - `gdpr-checklist.md`: based on https://business.gov.nl/running-your-business/legal-matters/how-to-comply-with-gdpr-rules-checklist, with each item mapped to the relevant GDPR article(s) (e.g. Art. 5(1)(c) data minimisation, Art. 7 consent, Art. 13 privacy notice)
- The GDPR checklist includes cookies and tracking (cookies, local storage, consent banners), citing the GDPR consent articles and noting the ePrivacy rules (Dutch Telecommunicatiewet) where relevant.
- Severity uses three levels: High, Medium, Low.
- Anything that cannot be verified from code alone is flagged as "needs human check".
- Running the skill writes the report as a markdown file next to the audited HTML file (e.g. `<page-name>-audit.md`) and prints a short summary in chat.
- The report contains a table with the columns: Issue | Location | WCAG criterion or GDPR article | Severity | Suggested fix.
- Skill template:

```markdown
---
name: web-compliance-audit
description: Audit an HTML page for WCAG 2.2 AA
  and GDPR issues before launch.
---

# Web compliance audit

## Steps

1. Read the HTML (and CSS if provided).
2. Check accessibility: <fill in — alt text,
   labels, contrast, headings, focus, lang...>
3. Check privacy/GDPR: <fill in — third-party
   requests, consent banner, form fields...>
4. Flag anything you cannot verify from code
   alone as "needs human check".

## Output

A table: Issue | Location | WCAG criterion or
GDPR article | Severity | Suggested fix
```

## Acceptance Criteria

- `.agents/skills/web-compliance-audit/SKILL.md` and `.claude/skills/web-compliance-audit/SKILL.md` exist, are identical, and follow the template with the steps filled in.
- `wcag-checklist.md` and `gdpr-checklist.md` exist in both skill folders and are referenced from `SKILL.md`; every GDPR item cites at least one GDPR article.
- Running the skill against `app/public/gdpr-wcag/exercise.html` writes `app/public/gdpr-wcag/exercise-audit.md`, whose table covers all 10 problems labelled in `solution.html` (extra findings are fine), each with location, WCAG criterion or GDPR article, severity and suggested fix:
  - GDPR: tracking cookies/local storage set before consent; cookie banner without an equal reject option; pre-ticked consent boxes; excessive form data (BSN, medical, gender, etc.); missing privacy notice (who, why, how long, rights)
  - WCAG: low text contrast; missing or meaningless image alt text; form fields without visible labels; non-button `div` used as submit; focus outline removed

## Out of Scope

- fixing issues, adding additional standards or checks beyond WCAG 2.2 AA and GDPR (ePrivacy is only noted alongside GDPR cookie items)
