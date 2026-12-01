# Online Hair Salon Inventory System

Vanilla PHP/MySQL inventory system for a hair salon. Built with HTML5, CSS3,
responsive layout, JavaScript DOM events, Fetch/AJAX, PHP sessions/includes,
PDO prepared statements, a simple MVC structure, and a JSON search API.
No framework, no CSS framework, and no JavaScript library is used.

## 1. Features

| Area | Implemented |
|---|---|
| Database | 5 tables: `users`, `categories`, `suppliers`, `products`, `stock_movements`. PKs, FKs, indexes, unique keys and 3NF design in `database/schema.sql`. |
| Authentication | Registration, login with `password_hash()`/`password_verify()`, session regeneration, CSRF-protected logout. |
| Authorization | `admin` and `staff` roles. User management is admin-only. |
| CRUD | Full create/read/update/delete for categories, products, suppliers, stock movements and users. Product stock is changed through stock movements, not by editing a product. |
| Stock ledger | Stock IN/OUT in a transaction with a row lock. Editing or deleting a movement recalculates product stock. Overselling is rejected. |
| Async feature | Debounced live product search using `fetch()` and `api/search_products.php`, with `AbortController`, JSON parsing and safe DOM `textContent` rendering. |
| Security | CSRF tokens on every state-changing form, `htmlspecialchars()` output escaping, server-side validation, prepared statements, method checks, FK constraints, role checks, no raw DB errors shown to users. |
| Front-end | Responsive CSS with mobile breakpoints, semantic forms/tables, client-side validation, confirmation prompts and accessible focus styles. |
| Dashboard | Interactive welcome dashboard with a live clock, animated KPI cards, tabbed alerts/activity/categories workspace, low-stock filtering, refresh feedback, rotating tips and role-aware quick actions. |

## 2. Setup (XAMPP)

1. Start **Apache** and **MySQL** in XAMPP.
2. Open phpMyAdmin or use the MySQL CLI.
3. Import `database/schema.sql`.

   **Warning:** `schema.sql` drops the existing tables before recreating them.
   Back up any data you want to keep before importing.

4. Import `database/seed.sql`. This adds demo users, categories, suppliers,
   products and stock movements. It is safe to run more than once.
5. Open the project at `http://localhost/Online_Hair_Salon_Inventory_System/`.

### Database credentials

Default XAMPP credentials are used in `config/database.php`:

| Setting | Default |
|---|---|
| Host | `localhost` |
| Database | `online_hair_salon_inventory_system` |
| User | `root` |
| Password | empty |

They can be overridden with environment variables `DB_HOST`, `DB_NAME`,
`DB_USER` and `DB_PASS`, which is recommended outside a local machine.

### Admin and user login details

Both demo accounts use password `SalonDemo#2026`. The login page also shows
these details as clickable cards that fill the form automatically.

| Account | Email | Password | Role | Access |
|---|---|---|---|---|
| Administrator | `admin@salon.example` | `SalonDemo#2026` | `admin` | Everything, including `users.php` |
| Staff / normal user | `staff@salon.example` | `SalonDemo#2026` | `staff` | Dashboard, products, categories, suppliers and stock movements; `users.php` returns HTTP 403 |

Notes:

- Open `http://localhost/Online_Hair_Salon_Inventory_System/login.php` and use
  either email above with the shared demo password.
- Accounts registered through `register.php` are created with the `staff`
  role by default.
- Change a password from `users.php` by editing the user and entering a new
  password of at least 8 characters. Leave the password blank to keep it.
- Remove or change these demo accounts before deploying publicly.

## 3. Project structure and MVC flow

```text
config/database.php          PDO connection
includes/bootstrap.php       session, helpers, shared controllers
includes/auth_check.php      requireAuth() and requireAdmin()
includes/csrf.php            CSRF generation/refresh/verification
includes/header.php          shared layout header and navigation
includes/footer.php          shared layout footer and JS include
models/*.php                 data access with PDO prepared statements
controllers/*.php            request validation and business logic
views/**/*.php               HTML templates
api/search_products.php      JSON endpoint
database/schema.sql          database structure
database/seed.sql            demo data
documentation/test_plan.md   manual and automated test cases
```

Request flow: `root page` -> `bootstrap` -> `auth/CSRF check` ->
`controller` -> `model` -> `view`. The root files are thin entry points;
database access and validation live in models/controllers, and HTML lives in
views.

## 4. Routes

| Route | Method | Purpose | Access |
|---|---|---|---|
| `index.php` | GET | Redirect to dashboard or login | public |
| `login.php` | GET/POST | Login form and authentication | public |
| `register.php` | GET/POST | Create a staff account | public |
| `logout.php` | POST only | Destroy session | logged in + CSRF |
| `dashboard.php` | GET | Interactive welcome dashboard, counts, low-stock alerts and activity | logged in |
| `categories.php` | GET/POST | Category CRUD | logged in + CSRF on POST |
| `products.php` | GET/POST | Product CRUD, activate/deactivate, live search UI | logged in + CSRF on POST |
| `suppliers.php` | GET/POST | Supplier CRUD | logged in + CSRF on POST |
| `stock_movements.php` | GET/POST | Stock movement CRUD and stock recalculation | logged in + CSRF on POST |
| `users.php` | GET/POST | User CRUD | admin + CSRF on POST |
| `api/search_products.php?q=...` | GET only | JSON product search | logged in |
| `test_connection.php` | GET | JSON health check | admin |

### JSON API example

```bash
curl -b cookies.txt "http://localhost/Online_Hair_Salon_Inventory_System/api/search_products.php?q=shampoo"
```

Example success response:

```json
{
  "success": true,
  "count": 1,
  "products": [
    {
      "product_id": 1,
      "name": "Moisture Shampoo",
      "brand": "Wella Professionals",
      "stock": 24,
      "reorder_level": 8,
      "price": "18000.00",
      "category_name": "Hair Care"
    }
  ]
}
```

Unauthenticated requests return HTTP 401 with `{"success":false,...}`.
Non-GET requests return HTTP 405. Search wildcards (`%` and `_`) are escaped.

## 5. Security notes

- Every POST that changes state first calls `requireCsrf()`, which verifies a
  session-bound random token with `hash_equals()`.
- Tokens are regenerated after login and successful registration.
- Passwords are stored as bcrypt hashes; the seeded hash was verified with
  `password_verify('SalonDemo#2026', $hash)`.
- All dynamic output in views passes through `e()` (`htmlspecialchars()` with
  `ENT_QUOTES | ENT_SUBSTITUTE`), while JavaScript uses `textContent`.
- All user-controlled SQL values are bound with PDO prepared statements.
- Numeric IDs are validated with `ctype_digit()`/`positiveInt()` before use.
- Role checks use the server-side session, never a hidden form field.
- Database exceptions are logged; users receive generic safe messages.

## 6. Test evidence

Environment: PHP 8.2.12, MariaDB 10.4.32, Windows/XAMPP, date 2026-11-30.

Commands used:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
mysql -uroot -e "SOURCE .../database/schema.sql; SOURCE .../database/seed.sql;"
```

A PowerShell + `curl.exe` smoke suite was run against the PHP built-in server
with real cookie jars and real form submissions. **30/30 checks passed**,
including:

- login page demo credential cards render and role pills display correctly
- unauthenticated redirect (302) and API rejection (401)
- wrong password rejection and correct login redirect (302)
- JSON search result and wildcard escaping
- create/read/update/delete for all five tables
- stock IN increases stock, stock OUT oversell rejected
- editing/deleting a movement recalculates stock
- invalid CSRF rejected (403)
- stored XSS rendered as HTML entities
- staff user blocked from `users.php` (403)
- admin cannot delete a category in use (FK restriction)
- no PHP syntax errors

Full case-by-case results are in `documentation/test_plan.md`.

## 7. Demo video / live demo script (2–3 minutes)

1. **0:00–0:20** - Show setup: XAMPP running, schema and seed imported, login page.
2. **0:20–0:45** - Log in as `admin@salon.example`, show dashboard counts and low-stock alert.
3. **0:45–1:15** - Create a category and supplier, then create a product in that category.
4. **1:15–1:45** - Type in the live search box and show JSON-powered results appearing without a page reload.
5. **1:45–2:20** - Record Stock IN, then try Stock OUT above available stock and show the rejection. Edit the movement and show stock recalculated.
6. **2:20–2:45** - Open Users, add a staff user, show staff login being blocked from Users with HTTP 403.
7. **2:45–3:00** - Show a CSRF-invalid POST being rejected and finish on the clean product list.

## 8. GitHub submission

1. Create a repository and clone it locally.
2. Copy this project folder into the repository (exclude browser cookie jars,
   logs and personal credentials).
3. Commit the source, `database/schema.sql`, `database/seed.sql`, `README.md`,
   and `documentation/test_plan.md`.
4. Push the commit and record the repository URL in your submission.
5. Attach or link the 2–3 minute demo video.

Do not commit real deployment credentials or production password hashes.

## 9. Originality

The application code, schema, views, scripts and documentation in this folder
were written specifically for this hair salon inventory project. It uses only
vanilla PHP, MySQL, HTML, CSS and JavaScript. No framework, UI kit or copied
student submission is included.
