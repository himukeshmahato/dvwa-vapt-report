# DVWA Mini VAPT Report

Hi, I am Mukesh Kumar Mahato. This is my beginner VAPT report.

I tested a small web app called DVWA Mini. I tested it on my own computer only. I did not test any public website.

## What is this?

DVWA Mini is a web app made to be weak on purpose, so we can learn. It runs on XAMPP on my own computer at `http://localhost/dvwa-mini/`. DVWA Security was set to **Low**.

I tested four common web bugs. I used a web browser and Burp Suite Community Edition. I checked the scores with the FIRST CVSS v3.1 calculator.

**Date:** 9 December 2026
**Target:** DVWA Mini (Local XAMPP — Apache, PHP, MySQL)
**Login used:** admin / password

## What did I find?

I found 4 bugs in total: 2 Critical, 1 Medium, and 1 Low.

| # | Bug | Where | How bad? | Score |
| :-: | :-- | :-- | :------: | :-----: |
| 1 | SQL Injection (SQLi) | `/vulnerabilities/sqli/?id=` | Critical | 9.8 |
| 2 | OS Command Injection | `/vulnerabilities/exec/` | Critical | 9.8 |
| 3 | Reflected XSS | `/vulnerabilities/xss_r/?name=` | Medium | 6.1 |
| 4 | Missing Security Headers | All pages | Low | 3.7 |

## What happened? (in simple words)

**1. SQL Injection — Critical, 9.8**
I typed `' OR '1'='1` in the User ID box. The app put it straight into the database question. It did not check it first. So I got all 5 users, not just one.

**2. OS Command Injection — Critical, 9.8**
I typed `127.0.0.1 & whoami` in the IP box. The app gave it straight to the computer to run. It did not check it first. So the computer ran `whoami` and showed `desktop-01cps0f\user`.

**3. Reflected XSS — Medium, 6.1**
I typed `<script>alert('XSS')</script>` in the name box. The app showed it straight back on the page. It did not clean it first. So the script ran. The page just said "Hello". It did not show my text as plain text.

**4. Missing Security Headers — Low, 3.7**
The app does not send safety headers. I checked `/index.php` at Low security. It sent only 11 headers. All six safety headers were missing: X-Frame-Options, Content-Security-Policy, X-Content-Type-Options, Strict-Transport-Security, Referrer-Policy, and Permissions-Policy. The only safety header there was `x-xss-protection: 0`. That one turns off the browser's XSS filter.

## Proof (9 December 2026, localhost only)

- **SQLi:** `' OR '1'='1` showed all 5 users — admin, gordonb, 1337, pablo, smithy.
- **Command Injection:** `127.0.0.1 & whoami` showed the ping output plus `desktop-01cps0f\user`.
- **Reflected XSS:** `<script>alert('XSS')</script>` ran. I took a real photo of the alert box myself. It says "localhost says XSS".
- **Missing Security Headers:** `/index.php` at Low had only 11 headers. All six safety headers above were missing.

## Full report

Please read the full PDF report. It has all 4 bugs, the steps, the fixes, and 8 screenshots (2 for each bug). Each screenshot has a red box around the payload and a red box around the result.

- Download the complete PDF report: [`DVWA-VAPT-Report.pdf`](./DVWA-VAPT-Report.pdf)

## Files in this repo

- `DVWA-VAPT-Report.pdf` — the full report (12 pages, A4). All 8 screenshots in it are real photos I took myself, with a red box around the payload and the result. Screenshots 7 and 8 are cut from one Burp Suite photo.
- `README.md` — this file
- `screenshots/` — the 8 screenshot pictures, 2 for each bug

## How to fix (short version)

1. **Fix first:** SQL Injection and Command Injection. Use prepared statements for the database. Only allow a real IP address for ping.
2. **Fix next:** Reflected XSS. Clean what the user types with `htmlspecialchars()` before you show it on the page.
3. **Make it stronger:** Add Content-Security-Policy, X-Frame-Options, and X-Content-Type-Options to all pages.

You can read the full fix, with code, in the PDF report.

## Warning

DVWA Mini is made to be weak on purpose, so we can learn. Please run it only on `localhost` / `127.0.0.1`. Never put it on a public web server. Never test a website you do not own.

> **Note:** I tested only on my own computer, in a closed lab, to learn. I tested only `http://localhost/dvwa-mini/`. I did not test any public system.
