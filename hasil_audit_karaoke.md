# Native Python Recon Surface: hy-karaoke-lounge.vercel.app

## Homepage (https://hy-karaoke-lounge.vercel.app/) — HTTP 200
- Server: `Vercel` | Content-Type: `text/html; charset=utf-8`
- Security Headers Present: Strict-Transport-Security
- Security Headers Missing: Content-Security-Policy, X-Frame-Options, X-Content-Type-Options, Referrer-Policy
- Cookies: XSRF-TOKEN (secure=False, httponly=False), acIWbln6sSm4Ws3B9ucMthTbqonW1VxhYSRnkNSj (secure=False, httponly=False), laravel-session (secure=False, httponly=False)


---
## File: 01_recon_analysis.md

Generated: 2026-12-01 11:50:12.273846  Model: openai/gpt-oss-20b

**1. ATTACK SURFACE ASSESSMENT – 3‑5 most promising angles**

| # | Angle | Why it matters (based on the data) |
|---|-------|------------------------------------|
| 1 | **Publicly exposed `.git/config`** | The URL `https://hy‑karaoke‑lounge.vercel.app/.git/config` returned 200. This is a classic source‑code leak that can expose repository URLs, branch names, and, most critically, environment variables or secrets that were committed. |
| 2 | **Weak session & CSRF protection** | Cookies (`XSRF‑TOKEN`, `acIWbln6sSm4Ws3B9ucMthTbqonW1VxhYSRnkNSj`, `laravel‑session`) are sent without `Secure` or `HttpOnly`. No `Content‑Security‑Policy` or `X‑Frame‑Options` headers are present. This opens the door to session hijacking, click‑jacking, and stored XSS. |
| 3 | **Login & reservation forms** | The site has `/login` and `/reservation` endpoints that likely accept POST data. With no API surface exposed, the web forms are the only vectors for authentication and data manipulation. |
| 4 | **Potential XSS in public pages** | The pages `/menu`, `/promos`, `/rooms` are static HTML pages that may contain user‑generated content (e.g., menu descriptions, promo text). Without CSP or XSS filtering, they are prime targets for reflected or stored XSS. |
| 5 | **Lack of rate‑limiting / brute‑force protection** | No evidence of CAPTCHA or rate‑limiting on `/login`. The presence of a login form without additional security hints suggests a low barrier to credential stuffing or brute‑force attacks. |

---

**2. PRIORITY HUNT PLAN – Ordered by likely impact**

| # | Target | What to test | Why it’s interesting | Tools / Payloads | Success indicator |
|---|--------|--------------|----------------------|------------------|-------------------|
| 1 | `https://hy‑karaoke‑lounge.vercel.app/.git/config` | Download & parse the file | Source‑code leak → secrets, repo URLs, CI tokens | `curl`, `grep`, `jq` (if JSON), manual inspection | Any `*.env`, `AWS_`, `GITHUB_`, `SECRET_` strings |
| 2 | `https://hy‑karaoke‑lounge.vercel.app/login` | • SQLi / NoSQLi on username/password fields<br>• Brute‑force / credential stuffing<br>• CSRF / session fixation | Login is the gateway to the app. Weaknesses here give full access. | `sqlmap`, `hydra`, `burp suite` (Intruder), custom scripts | Successful login with default creds or SQLi bypass |
| 3 | `https://hy‑karaoke‑lounge.vercel.app/reservation` | • XSS (reflected & stored)<br>• SSRF via any redirect/URL param (if present)<br>• CSRF | Reservation form is likely to accept user input that may be stored or displayed. | `burp suite` (Repeater), `OWASP ZAP`, `XSSer` | Payload executed in the browser or stored in the DB |
| 4 | `https://hy‑karaoke‑lounge.vercel.app/menu`, `/promos`, `/rooms` | • XSS (reflected via query strings or form inputs)<br>• Click‑jacking test | These pages are public; XSS here can affect all visitors. | `burp suite` (Repeater), `OWASP ZAP`, `XSSer` | Payload executed in the page context |
| 5 | Session cookie handling | • Cookie theft via XSS<br>• Session fixation (set cookie manually) | Cookies lack `Secure`/`HttpOnly`; can be hijacked. | `burp suite` (Intruder), manual cookie manipulation | Session cookie accepted by the server after injection |
| 6 | Header analysis | • Verify absence of `X‑Frame‑Options`, `Content‑Security‑Policy` | Enables click‑jacking and XSS. | `curl -I`, `burp suite` (Headers) | 200 OK with missing headers |
| 7 | Rate‑limiting / brute‑force | • Send rapid POSTs to `/login` | No CAPTCHA or lockout hints. | `hydra`, `burp suite` (Intruder) | Successful login after many attempts |

---

**3. RED FLAGS – Patterns that hint at deeper issues**

| Flag | What it suggests | Why it matters |
|------|------------------|----------------|
| `.git/config` publicly accessible | The repo is likely public or mis‑configured. Secrets, CI/CD tokens, or internal URLs may be exposed. | High‑impact credential leakage. |
| No `Content‑Security‑Policy` or `X‑Frame‑Options` | The app is vulnerable to click‑jacking and XSS. | Broad attack surface. |
| Session cookies without `Secure`/`HttpOnly` | Session hijacking is trivial. | Low‑effort credential theft. |
| Presence of `/login` and `/reservation` but no API surface | All auth and data flows are via web forms; likely no hardened API. | Forms are often poorly validated. |
| No `robots.txt` restrictions | The site is open; no hidden directories indicated. | No obvious hidden endpoints, but the `.git` file shows mis‑config. |

---

**4. KILL LIST – What to skip given the data**

| Item | Reason |
|------|--------|
| Search for hidden API endpoints (`/api/*`) | No API endpoints were discovered. |
| Look for `.env` or other config files beyond `.git/config` | Not listed; focus on the one that exists. |
| Test for SSRF via redirect parameters | No redirect or URL parameters were identified. |
| Scan for file upload endpoints | No upload‑like URLs were found. |
| Probe for SAML/SSO or OAuth flows | No SSO endpoints or redirects were listed. |
| Test for WebSocket endpoints | No WebSocket URLs were present. |
| CI/CD pipeline exploitation | No pipeline URLs or secrets were exposed. |

---

**5. TIME ALLOCATION – 4‑hour sprint**

| Time | Activity | Rationale |
|------|----------|-----------|
| 30 min | Download & analyze `.git/config` | Highest impact; secrets may be found instantly. |
| 45 min | Manual & automated login brute‑force / SQLi | Quick win if weak credentials or injection exists. |
| 45 min | XSS & CSRF testing on `/reservation` | Likely to store data; high impact if stored XSS. |
| 30 min | XSS testing on `/menu`, `/promos`, `/rooms` | Public pages; easy to test with Burp Repeater. |
| 30 min | Session cookie manipulation & click‑jacking test | Demonstrate cookie theft and frameability. |
| 30 min | Header & rate‑limit checks | Confirm missing protections; quick to verify. |
| 30 min | Consolidate findings, craft proof‑of‑concepts | Prepare report and next‑step recommendations. |

**Total**: 4 hours

---

**Bottom line**  
Start with the `.git/config` file – it’s the most likely source of secrets. If nothing useful is found, pivot to the login and reservation forms for injection and XSS. The lack of security headers and weak cookies means any successful XSS or session hijack will give you a persistent foothold. Focus on these vectors; the rest of the surface is either not present or already covered by the above steps.