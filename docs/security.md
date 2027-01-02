# TRAVESTRO - Security check

Checked on 2 January 2027 by B M NIHAD ALIM (23-55295-3) against the CO4 marking
("Basic Web Security") and the security chapter of the PHP lecture notes.

## 1. Protections in the project

| Attack / risk | How TRAVESTRO stops it | Where |
|---|---|---|
| **SQL injection** | Every query that uses input is a prepared statement (`mysqli_prepare` + `mysqli_stmt_bind_param`). The only SQL built with text (`signupValueExists`) uses table and column names from our own code, never from the user. | all files in `models/` |
| **XSS** (a user's text running as code) | PHP views print user text with `htmlspecialchars()`. JavaScript puts text from the APIs into the page with `textContent`, never `innerHTML`. Values printed without escaping are only our own constants, ENUM values from the database, or numbers. | `views/`, `js/` |
| **CSRF** (another site sending a form as you) | Every form has a hidden `csrf` token from the session. `index.php` refuses every POST without the right token (403). APIs that change data check the token inside the JSON (`api/tickets.php`, `api/nights.php`). Sign out is a POST, not a link. | `index.php`, `helpers/session.php` |
| **Stolen passwords** | Only `password_hash()` (bcrypt) is stored. Sign in uses `password_verify()`. A password is never sent back to a form or in any API answer. | `models/Auth.php`, `models/User.php`, `models/Signup.php` |
| **Guessing usernames** | A wrong username and a wrong password give the same message. | `controllers/AuthController.php` |
| **Session fixation** | `session_regenerate_id(true)` after sign in and sign out. | `helpers/session.php` |
| **Session cookie theft** | The cookie is `httponly` (JavaScript cannot read it) and `samesite=Lax`. | `helpers/session.php` |
| **A forgotten sign in on a shared PC** | Signed out after 30 minutes without activity. | `checkIdleTimeout()` in `helpers/session.php` |
| **Opening pages of another role** | `requireRole()` is the first line of every protected page (not signed in: sign in page; wrong role: 403). APIs answer 401 / 403 with `requireApiRole()`. A suspended account is signed out on its next request. | `controllers/`, `helpers/api.php` |
| **Changing another user's data** (changing `edit=5` in the address) | Owner check: every query on trips, rooms, tours, stops, reviews, wishlist and expenses has `owner_id = ?` with the id from the **session**. Another user's id gives 404. | all files in `models/` |
| **Wrong or harmful input** | JavaScript checks each form first, and PHP checks it again (`validate...()` in the models) before anything is saved. Lists (roles, statuses, cities) only accept values from our own arrays. | `js/`, `models/`, `helpers/validation.php` |
| **REST API writes by strangers** | POST / PUT / DELETE on `api/tours.php` need `Authorization: Bearer <API_KEY>`. The example key from GitHub is always refused. | `helpers/api.php` |
| **Reading code, the database file or the log** | `.htaccess` answers 403 for `config/`, `helpers/`, `controllers/`, `models/`, `views/`, `database/`, `logs/` and `.git`, and turns off folder listings. | `.htaccess` |
| **Database password on GitHub** | `config/config.php` is in `.gitignore`; only `config.example.php` is shared. | `.gitignore` |
| **Error details shown to visitors** | `display_errors` is off. The exact error goes to `logs/error.log` (`fopen` / `fwrite`); visitors see a short 500 page, APIs a short JSON error. | `config/startup.php` |
| **Clickjacking** (our page inside another site's frame) | `X-Frame-Options: DENY`. `X-Content-Type-Options: nosniff` stops the browser guessing file types. | `config/startup.php` |
| **Double submit on refresh** | Post/Redirect/Get: after saving, the page redirects, so F5 does not send the form again. | all controllers |

## 2. What was changed in this check

1. `requireToken()` refuses the example API key.
2. Idle timeout of 30 minutes (`checkIdleTimeout()`).
3. `.htaccess` also blocks `.git`, `.gitignore` and `.htaccess`.
4. Two security headers in `config/startup.php`.

## 3. Before a real launch (outside this course)

- Use HTTPS and mark the session cookie `secure`.
- Limit sign in attempts per username and IP address.
- Use a MySQL user with fewer rights than `root`, with a password.
