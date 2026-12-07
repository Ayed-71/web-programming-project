# Sadaqa — PHP + MySQL

## Run it with XAMPP
1. Install XAMPP, then start **Apache** and **MySQL** in the control panel.
2. Copy the whole `Sadaqa.v3` folder into `C:\xampp\htdocs\` (macOS: `/Applications/XAMPP/htdocs/`).
3. Open http://localhost/phpmyadmin, choose **Import**, select `Sadaqa.v3/database/sadaqa.sql`, and run it.
4. Open http://localhost/Sadaqa.v3/css+%20html/HTML/

Do not open the files by double-clicking them; PHP only runs through Apache.

**Admin account:** `admin@sadaqa.test` / `Admin@12345`
**Normal user:** create one from the signup page.
**Test card:** TEST USER, 4242 4242 4242 4242, 12/30, 123

If your MySQL has a password, set it in `css+ html/HTML/includes/config.php`.
Importing `sadaqa.sql` again erases all data.

## Database tables
| Table | Holds |
|---|---|
| users | email, hashed password, role (user or admin) |
| categories | the 7 campaign types and their images |
| campaigns | title, description, goal, status (pending, active, inactive), owner |
| donations | one row per checkout |
| donation_items | the campaigns paid for in each checkout |
| contact_messages | messages from the contact page |

The collected amount is not stored on the campaign; it is calculated from `donation_items`.

## Files
- `includes/init.php`: database connection, session, login checks, shared functions
- `includes/header.php`, `footer.php`: shared page parts
- each `.php` page: PHP logic at the top, your HTML below

## Security
- Prepared statements (SQL injection)
- `htmlspecialchars` on output (XSS)
- `password_hash` / `password_verify`
- CSRF token on forms
- Admin pages check the role on the server
- Donation amounts are re-checked on the server inside a transaction
- Card details are never stored (payment is a demo)

## Not implemented
- "Remember me" and "Forgot password" on the login page do nothing (the second needs an email service).
- Campaigns cannot be edited or deleted, only activated or deactivated.
- The cart stays in the browser (localStorage); the database is written at checkout.

Change the admin password from the profile page before putting the site online.
