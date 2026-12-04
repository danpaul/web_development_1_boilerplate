# Tasks: GDPR/WCAG compliance audit skill

Plan: [./plan.md](./plan.md) · Spec: [./spec.md](./spec.md)

## Sources

- [x] Fetch https://www.w3.org/WAI/WCAG22/quickref/ (A + AA) and check the criteria list in the plan (numbers, names, levels)
- [x] Fetch the business.gov.nl GDPR checklist and note its headings for grouping

## wcag-checklist.md (`.claude/skills/web-compliance-audit/`)

- [x] Title, source link, inclusion rule (single page, checkable from HTML/CSS/JS)
- [x] One table per principle: `SC | Name | Level | What to check in code`; "needs human check" marked where code only partly answers
- [x] All criteria listed in the plan; only Level A and AA
- [x] Closing line: multi-page criteria (2.4.5, 3.2.3, 3.2.4, 3.2.6), AAA and 4.1.1 left out

## gdpr-checklist.md (`.claude/skills/web-compliance-audit/`)

- [x] Title, source link, ePrivacy/Telecommunicatiewet Art. 11.7a note
- [x] Table `# | Check | What to look for in code | GDPR article(s) | Code-verifiable?` with the 18 items from the plan, grouped under the business.gov.nl headings
- [x] Every row cites at least one GDPR article
- [x] Cookie/storage/banner rows also note Telecommunicatiewet Art. 11.7a

## SKILL.md (`.claude/skills/web-compliance-audit/`)

- [x] Template frontmatter + `disable-model-invocation: true`; template heading, steps 1–4 and Output kept
- [x] Usage line; argument handling (no path → ask; missing file → stop)
- [x] Step 1 scope: given HTML (with line numbers) + given CSS + inline style/script/handlers; no other pages, no fetching linked files; ignore comments; framework class values allowed if named
- [x] Step 2 filled in and links `wcag-checklist.md`
- [x] Step 3 filled in and links `gdpr-checklist.md`
- [x] Step 4: `[Needs human check]` prefix in the Issue cell, still with a severity; one combined row for organisational GDPR items
- [x] Severity rubric (High / Medium / Low) as in the plan
- [x] Output: write `<page-name>-audit.md` next to the HTML (overwrite); header, summary counts, 5-column table; one row per issue, sorted High→Low then by line; `file:line` + element locations; `|` escaped
- [x] Chat summary: path, counts, up to 5 High issues; not the full table

## Mirror and docs

- [x] Copy `.claude/skills/web-compliance-audit/` to `.agents/skills/web-compliance-audit/` (identical)
- [x] Do **not** edit `skills-lock.json`
- [x] Replace the `AGENTS.md` skills bullet with the line from the plan

## Verify

- [x] `diff -r .agents/skills/web-compliance-audit .claude/skills/web-compliance-audit` → nothing
- [x] `git diff skills-lock.json` → nothing
- [x] Every GDPR checklist row has an `Art.` citation; every WCAG row has an SC number and A/AA
- [ ] Ask the user to run `/web-compliance-audit app/public/gdpr-wcag/exercise.html` (the skill can't be model-invoked)
- [ ] `exercise-audit.md` covers all 10 problems (5 GDPR, 5 WCAG from the spec), each with location, criterion/article, severity, fix
- [ ] The report doesn't use `solution.html` or the page's HTML comment
- [ ] Delete `app/public/gdpr-wcag/exercise-audit.md`
- [ ] `git status`: only the 2 skill folders, `AGENTS.md` and the spec folder changed
