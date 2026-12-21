# Member dashboard update: what changed and why

Tested here on PHP 8.3 + MariaDB 10.11 with 38 automated checks (register, log in, shop, pay, stock, receipt, email, profile, admin pages, analytics vs SQL): all passed. Not tested: sending real email through Gmail/SMTP (no internet in my test environment), and XAMPP itself.

## 1. How your project compares with the rubric (member side)
| Rubric item | Before | Now |
|---|---|---|
| Public user: checkout sends to registration | Always went to registration, even for logged-in members | Guests go to registration; logged-in members go straight to `checkout.php` (`member_status.php`) |
| Registration form + password rules | OK | Kept all rules. Adds CSRF, show-password, inline errors (no pop-ups), goes to login after success and keeps the cart |
| Member login / logout | Stop-gap login | Restyled, safe `?next=` redirect, logout unchanged |
| Edit profile | OK | Unchanged logic + email notice after a change |
| **Browse by category + search + add to cart (member dashboard)** | Missing: "Shop" link left the dashboard | New `member_shop.php` inside the dashboard, same cart as the storefront |
| View transactions (date, time, price, qty, subtotal, total) | OK (`history.php`) | Unchanged logic, new look |
| Checkout with dummy payment | OK, server-side prices, stock check | Unchanged |
| Receipt on-screen / PDF | OK (print to PDF) | Added "Email me this receipt" button |
| **Email notification to user** | Missing (only an empty hook) | New `mailer.php`: welcome email, payment receipt email, account-change notice |
| Frontend in sync with admin | Different orange header style | Same design system: `member.css` = admin tokens, sidebar, tiles, panels |

## 2. Install
1. Extract this zip into your project root and **overwrite** when asked. Files in this zip: all new/changed member files, `admin/_bootstrap.php`, `admin/reports.php`, `admin/assets/dashboard.js`, `sql/02_demo_data.sql`.
2. Your own files not in this zip stay as they are: `checkout.php`, `history.php`, `member_logout.php`, `security.php`, `db_connect.php`, `get_products.php`. I did not change them.
3. Copy the new email lines from `config.example.php` into your real `config.php` (keep `APP_ENV` as `'local'` on your laptop).
4. Optional demo data: `sql/02_demo_data.sql` now gives the 5 demo members the password `Demo@123` (log in with e.g. `aisyah@example.com`).

## 3. Clean up your repo (important)
Your zip contains **two copies** of the admin files. Keep only the ones in `admin/`. Delete these from the project root: `_bootstrap.php`, `_layout.php`, `api_analytics.php`, `index.php`, `login.php`, `logout.php`, `members.php`, `product_form.php`, `products.php`, `reports.php`, `admin.css`, `dashboard.js`, `assets/`. The root `index.php` would otherwise open **before** your storefront `index.html` on XAMPP. Also keep `config.php` out of GitHub (`.gitignore` added).

## 4. Email setup
- Demo without internet: leave `MAIL_SMTP_HOST` empty and `APP_ENV` = `'local'`. Every email is saved as a `.eml` file in `mail_outbox/` (open it with any mail app or a text editor to show your lecturer).
- Real email with Gmail: `MAIL_SMTP_HOST='smtp.gmail.com'`, port `587`, secure `'tls'`, user = your Gmail, pass = a Google **App password** (Account > Security > 2-Step Verification > App passwords), and set `MAIL_FROM` to the same Gmail.
- Live hosting: some free hosts block outgoing SMTP. Test on the real host early; `mail()` may work there instead.

## 5. Test script for the demo
1. Open `index.html`, add items, press Checkout (as guest) > Register > log in > you land on Checkout.
2. Pay with any 16 digits, e.g. `1111 2222 3333 4444` > receipt appears > press "Email me this receipt".
3. Dashboard shows the order; history shows date, time, price, qty, subtotal, total; admin sees the same order in Reports (status `Pending Pickup` or `Pending Delivery`).

## 6. Known gaps (not required by the rubric)
- Orders stay "Pending" forever: there is no admin screen to mark them Completed or Cancelled yet.
- Quantities are whole numbers only (no 0.5 kg).
- Product pictures are file names only, so the shop shows letters in place of photos until real image files are added.
