# Admin guide

Set up the project first: see [README.md](README.md).

## Log in
Address: `http://localhost/MiniPeringgitprototype/admin/login.php`
Username `admin`, password `Admin@123`. The session ends after 15 minutes of inactivity.

## Change the admin password
1. Create a file `hash.php` in the project folder containing:
   `<?php echo password_hash('YourNewPassword', PASSWORD_DEFAULT);`
2. Open `http://localhost/MiniPeringgitprototype/hash.php` and copy the result.
3. In phpMyAdmin run: `UPDATE admin SET PasswordHash = 'paste-here' WHERE Username = 'admin';`
4. Delete `hash.php`.

## Pages
| Page | What it does |
|---|---|
| Dashboard | Summary cards, sales charts and low-stock list |
| Products & prices | Add, edit, search, hide or delete products |
| Registered members | Read-only list of members |
| Email test | Shows email settings and sends a test email |
| Transaction reports | Daily, weekly or monthly sales, with Print, PDF and CSV |

## Products
- Selling price is calculated from cost price and markup.
- There is no image upload. Put the picture in `images/products/` and type its path, for example `images/products/sawi.svg`.
- A product that has orders cannot be deleted. Mark it unavailable instead.

## Report rules
- Revenue is the total of all orders that are not `Cancelled`.
- Weeks start on Monday.
- The date range includes both the From and To days.

## Check the numbers
1. Open `sql/03_verify_queries.sql` and set `@from` and `@to` to the dates shown on your dashboard.
2. Run queries A to E in phpMyAdmin and compare with the dashboard.
3. Run section F. Each query should return no rows.

## Known limit
The admin cannot change an order's status yet.
