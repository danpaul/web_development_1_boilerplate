# GDPR checklist (web page)

Source: [Checklist: How to comply with GDPR rules (business.gov.nl)](https://business.gov.nl/running-your-business/legal-matters/how-to-comply-with-gdpr-rules-checklist), mapped to GDPR articles.

For cookies and similar techniques (`localStorage`, `sessionStorage`, pixels, fingerprinting), the ePrivacy rules apply alongside the GDPR. In the Netherlands these are in the Telecommunicatiewet, Art. 11.7a: storing or reading information on the user's device needs prior consent, unless it is strictly necessary.

Code-verifiable: **Yes** = the code answers it; **Partly** = the code shows part of it; **Needs human check** = depends on the organisation or the server.

## You need a good reason to process personal data

| # | Check | What to look for in code | GDPR article(s) | Code-verifiable? |
|---|-------|--------------------------|-----------------|------------------|
| 1 | Legal basis for each purpose | Each form/data flow has a clear purpose; where consent is the basis, there is a real consent step. Stated basis in the privacy notice. | Art. 6(1) | Partly |
| 5 | Valid consent | Consent checkboxes are not pre-ticked (`checked`), one checkbox per purpose (newsletter, partners, ads not bundled), text says what the user agrees to. | Art. 4(11), Art. 7, Recital 32 | Yes |
| 6 | Consent not a condition of the service/entry | Submit doesn't require (`required`) agreeing to marketing/sharing; consent not bundled with terms or entry. | Art. 7(4) | Yes |
| 7 | Withdrawing consent as easy as giving it | A visible way to change/withdraw consent later (cookie settings link, unsubscribe info). | Art. 7(3) | Partly |
| 12 | Cookies / storage / fingerprinting only after consent | `document.cookie`, `localStorage`, `sessionStorage`, tracking pixels, analytics tags, or fingerprinting (canvas, `navigator` properties) run on page load before the user chooses, except strictly necessary ones. Note cookie names, purposes and `max-age`/`expires`. | Art. 6(1)(a), Art. 7; ePrivacy: Telecommunicatiewet Art. 11.7a | Yes |
| 13 | Cookie banner | Reject is as easy and prominent as Accept (same level, same size/style, no extra clicks); no "by continuing to browse you agree"; granular choices per purpose; banner doesn't set cookies before a choice. | Art. 4(11), Art. 7(3); ePrivacy: Telecommunicatiewet Art. 11.7a | Yes |
| 15 | Profiling / personalised advertising | Ad-profile cookies, "personalised offers", interest scoring: only with explicit opt-in consent; right to object stated. | Art. 6(1)(a), Art. 21, Art. 22 | Partly |

## Never ask for more information than you need

| # | Check | What to look for in code | GDPR article(s) | Code-verifiable? |
|---|-------|--------------------------|-----------------|------------------|
| 2 | Data minimisation | Every form field is needed for the stated purpose; flag date of birth, gender, full address, phone, employer, income, etc. when the purpose doesn't need them; optional fields marked; privacy-friendly defaults. | Art. 5(1)(c), Art. 25(2) | Partly |
| 3 | Special-category data | Fields for health/medical info, ethnicity, religion, political opinion, sexual orientation, biometrics, union membership. | Art. 9 | Yes |
| 4 | National identification number (BSN) | Fields asking for BSN/citizen service number/passport number. Only allowed where a law requires it (UAVG Art. 46). | Art. 87 | Yes |

## Do not store the data for longer than necessary

| # | Check | What to look for in code | GDPR article(s) | Code-verifiable? |
|---|-------|--------------------------|-----------------|------------------|
| 14 | Storage limitation | Cookie/storage lifetimes (`max-age`, `expires`, `localStorage` that never expires) are proportionate; the retention period is stated in the privacy notice. Retention actually applied server-side: needs human check. | Art. 5(1)(e), Art. 13(2)(a) | Partly |

## Tell your customers in a privacy statement what you do with their data

| # | Check | What to look for in code | GDPR article(s) | Code-verifiable? |
|---|-------|--------------------------|-----------------|------------------|
| 8 | Privacy notice at the point of collection | A privacy notice is present or linked near the form, and covers: controller and contact details, purposes, legal basis, recipients, retention, rights (access, rectification, erasure, objection, portability, withdraw consent), complaint to the Autoriteit Persoonsgegevens, transfers outside the EU. Plain language. | Art. 12, Art. 13 | Partly |
| 9 | Data subject rights can be exercised | A contact/route for access, correction, deletion and objection requests is given. Whether requests are actually handled: needs human check. | Art. 12, Art. 15–22 | Needs human check |

## Make sure the data is properly secured

| # | Check | What to look for in code | GDPR article(s) | Code-verifiable? |
|---|-------|--------------------------|-----------------|------------------|
| 16 | Security | Form `action` uses HTTPS (or is relative on an HTTPS site); personal data not sent with `method="get"` (ends up in URLs/logs); no personal data in `localStorage`/`sessionStorage`; no `http://` resources (mixed content). | Art. 25, Art. 32 | Partly |

## Only share personal data with permission and have clear agreements

| # | Check | What to look for in code | GDPR article(s) | Code-verifiable? |
|---|-------|--------------------------|-----------------|------------------|
| 10 | Sharing with partners/third parties | Text or code that shares data with partners/sponsors/advertisers is disclosed, has a lawful basis (separate consent), and recipients are named. Processor agreements: needs human check. | Art. 6, Art. 13(1)(e), Art. 28 | Partly |
| 11 | Third-party requests | External `src`/`href` (CDNs, Google Fonts, analytics, maps, video embeds, social widgets) send the visitor's IP address on load; transfers outside the EU need a basis. Prefer self-hosting or loading after consent. | Art. 6, Art. 44–46 | Yes |

## Check if you have other obligations under the GDPR

| # | Check | What to look for in code | GDPR article(s) | Code-verifiable? |
|---|-------|--------------------------|-----------------|------------------|
| 17 | Children's data | Page aimed at or likely used by children under 16 and relying on consent: parental consent needed. | Art. 8 | Needs human check |
| 18 | Organisational duties (also covers the "Report data leaks" and "Make an overview of how you process data" headings) | Records of processing, data breach procedure (report to the AP within 72 hours), DPIA for high-risk processing (e.g. health data, profiling), data protection officer. Report as **one** combined row. | Art. 30, Art. 33–34, Art. 35, Art. 37 | Needs human check |
