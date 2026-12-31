# Pasar Mini Peringgit Permai (prototype)

A web app for a mini market: public storefront, member shopping and receipts, and an admin dashboard.
Built with PHP, MySQL/MariaDB, HTML, CSS and JavaScript.

- Member features: [MEMBER_README.md](MEMBER_README.md)
- Admin features: [ADMIN_README.md](ADMIN_README.md)

## What you need
- [XAMPP](https://www.apachefriends.org/) with PHP 8.0 or newer (Apache + MySQL)
- A web browser
- Internet connection for the charts, PDF export, page animation and real email

## Setup

### 1. Put the project in XAMPP
Copy the project folder into `htdocs` and name it `MiniPeringgitprototype`:

    C:\xampp\htdocs\MiniPeringgitprototype\index.html

(macOS: `/Applications/XAMPP/htdocs/`)

### 2. Start the servers
Open the XAMPP Control Panel and start **Apache** and **MySQL**.

### 3. Create the config file
Copy `config.example.php` and name the copy `config.php`.
The database values already match a default XAMPP install.
If you already have a `config.php`, keep it.

### 4. Create the database
1. Open http://localhost/phpmyadmin
2. Click **New**, type `mini_peringgit_db`, click **Create**.
3. Click `mini_peringgit_db` on the left, open the **Import** tab, and import these files **one at a time, in this order**:

| Order | File | What it does | Needed? |
|---|---|---|---|
| 1 | `mini_peringgit_db.sql` | Main tables | Yes |
| 2 | `sql/01_admin_schema.sql` | Order and payment tables, admin account | Yes |
| 3 | `sql/02_demo_data.sql` | Categories, 14 products, 5 members, about 170 orders | Recommended. Import once only |
| 4 | `sql/04_product_images.sql` | Pictures for the 14 demo products | If you imported file 3 |

**Do not import `database.sql`.** It is an older design for a different database name.
`sql/03_verify_queries.sql` is for checking the reports, not for setup.

If you skip file 3, there are no categories or products. Add the categories in phpMyAdmin before adding products.

### 5. Open the app
| Page | Address |
|---|---|
| Storefront | http://localhost/MiniPeringgitprototype/ |
| Member login | http://localhost/MiniPeringgitprototype/member_login.php |
| Admin login | http://localhost/MiniPeringgitprototype/admin/login.php |

Do not open the files by double-clicking them. PHP only runs through `http://localhost`.

### Demo accounts
| Role | Login | Password |
|---|---|---|
| Admin | `admin` | `Admin@123` |
| Member (needs file 3) | `aisyah@example.com` | `Demo@123` |

Change these passwords before putting the site online.

## Email setup (receipts)
A member gets a receipt by email when they click **Email me this receipt**.

1. Turn on [2-Step Verification](https://myaccount.google.com/security) for the Gmail that will send the emails.
2. Create an [App password](https://myaccount.google.com/apppasswords).
3. In `config.php`, put the Gmail address in `MAIL_SMTP_USER` and the App password in `MAIL_SMTP_PASS`.
4. Log in as admin, open **Email test**, and send a test to yourself.

Demo members use `@example.com` addresses, which cannot receive email. To test a receipt, register a member with your real email.

Without the Gmail details the rest of the app still works, and in local mode a copy of each email is saved in `mail_outbox/`.

## Quick check after setup
1. The storefront shows products.
2. Register a new member and log in.
3. Add items to the cart and check out. Use any 16 digits as the card number.
4. On the receipt, click **Email me this receipt** and check your inbox and spam folder.
5. Log in as admin. The new order appears in **Transaction reports**.

## Problems
| Problem | Fix |
|---|---|
| Apache or MySQL will not start | Another program is using the port. Check the XAMPP log. |
| "Database connection failed" | Start MySQL and check the database values in `config.php`. |
| `config.php` "failed to open" | Do setup step 3. |
| "Table ... doesn't exist" | Import the files in step 4 in the right order. |
| 404 Not Found | Check the folder name in `htdocs` matches the address. |
| PHP code shows as text, or the page is blank | Open it through `http://localhost` with Apache running. |
| No products | Import `sql/02_demo_data.sql`, or add products as admin. |
| Email not sent | Read the reason on the Email test page. Check the Gmail address and App password. |
| Demo member password is wrong | You imported an older demo file. Register a new member instead. |

## Keep private
Never upload `config.php` or `mail_outbox/*.eml` to GitHub. `.gitignore` already excludes them.
