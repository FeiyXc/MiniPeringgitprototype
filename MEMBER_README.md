# Member guide

Set up the project first: see [README.md](README.md).

## What a member can do
| Feature | Page |
|---|---|
| Register | `register_user.php` |
| Log in and log out | `member_login.php`, `member_logout.php` |
| Dashboard with spending chart and recent orders | `member_dashboard.php` |
| Browse by category, search, add to cart | `member_shop.php` (guests use `index.html`) |
| Check out with dummy payment | `checkout.php` |
| View and print a receipt, or email it | `receipt.php` |
| Transaction history | `history.php` |
| Edit profile and password | `profile.php` |

## Rules
- **Password:** 6 to 8 characters, at least 1 uppercase letter, 1 number and 1 symbol, no spaces.
- **Phone:** Malaysian mobile number, for example `0123456789`.
- **Name:** 2 to 60 letters and spaces.
- **Session:** logged out after 30 minutes of inactivity.
- **Payment:** dummy only. A card number is any 16 digits and is not stored.
- Email verification is not required.

## Emails
| Email | When it is sent |
|---|---|
| Receipt | Only when the member clicks **Email me this receipt** (wait 1 minute before resending) |
| Welcome | After registration |
| Account updated | After a profile or password change |

## Demo steps
1. Open `index.html`, add items and press Checkout as a guest.
2. Register, then log in. You arrive at Checkout with your cart.
3. Choose Self-Pickup or Delivery and pay.
4. On the receipt, use **Print / Save as PDF** or **Email me this receipt**.
5. Check **My transactions**.

## Known limits
- Orders stay "Pending": there is no screen to mark them Completed or Cancelled.
- Quantities are whole numbers only.
