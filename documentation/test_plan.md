# Online Hair Salon Inventory System - Test Plan

Environment: PHP 8.2.12, MariaDB 10.4.32, XAMPP on Windows, 2026-11-30.
The smoke checks were executed with real HTTP requests and cookie jars against
the PHP built-in server. `php -l` was run on every PHP file.

| No. | Test case | Type | Expected result | Actual result | Status | Evidence |
|---|---|---|---|---|---|---|
| 1 | Open login page | Happy | HTTP 200 and CSRF input present | HTTP 200, token found | Passed | Smoke check 1 |
| 2 | Open dashboard without login | Failure | Redirect to login (302) | HTTP 302 | Passed | Smoke check 2 |
| 3 | Login with wrong password | Failure | Reject and show error | "Incorrect email or password." | Passed | Smoke check 3 |
| 4 | Login with correct admin details | Happy | Redirect to dashboard | HTTP 302 | Passed | Smoke check 4 |
| 5 | Open products after login | Happy | Product table rendered | "All Products" found | Passed | Smoke check 5 |
| 6 | Call JSON API without login | Failure | HTTP 401 JSON | HTTP 401 | Passed | Smoke check 6 |
| 7 | Search products via Fetch API | Happy | JSON success and matches | HTTP 200, count=1 | Passed | Smoke check 7 |
| 8 | Search with `%` wildcard | Failure | Treated as literal, not wildcard | count=1, match `Developer 6%` | Passed | Smoke check 8 |
| 9 | Create category | Happy | Success message | "Category added successfully" | Passed | Smoke check 9 |
| 10 | Store `<img ...>` as category name and render list | Failure/XSS | Rendered as text entities | `&lt;img` present, raw `<img` absent | Passed | Smoke check 10 |
| 11 | Create supplier | Happy | Success message | "Supplier added successfully" | Passed | Smoke check 11 |
| 12 | Create product with valid category | Happy | Product saved | "Product added successfully" | Passed | Smoke check 12 |
| 13 | Submit negative product price | Failure | Server rejects price | "Enter a valid price" | Passed | Smoke check 13 |
| 14 | Record Stock IN | Happy | Stock increases | stock changed 0 -> 10 | Passed | Smoke check 14 |
| 15 | Record Stock OUT above available stock | Failure | Reject oversell | "Not enough stock available" | Passed | Smoke check 15 |
| 16 | Edit stock movement quantity | Happy | Stock recalculated | stock changed 10 -> 14 | Passed | Smoke check 16 |
| 17 | Delete stock movement | Happy | Stock recalculated | stock changed 14 -> 0 | Passed | Smoke check 17 |
| 18 | Submit POST with invalid CSRF token | Failure | HTTP 403 | HTTP 403 | Passed | Smoke check 18 |
| 19 | Register a new staff user | Happy | Account created | "Registration successful" | Passed | Smoke check 19 |
| 20 | Login as new staff user | Happy | Redirect to dashboard | HTTP 302 | Passed | Smoke check 20 |
| 21 | Staff opens users page | Failure | HTTP 403 | HTTP 403 | Passed | Smoke check 21 |
| 22 | Admin creates user | Happy | User saved | "User added successfully" | Passed | Smoke check 22 |
| 23 | Admin edits user | Happy | User updated | "User updated successfully" | Passed | Smoke check 23 |
| 24 | Admin deletes user | Happy | User removed | "User deleted successfully" | Passed | Smoke check 24 |
| 25 | Delete category assigned to a product | Failure | FK RESTRICT blocks delete | "cannot be deleted" | Passed | Smoke check 25 |
| 26 | Edit product name/brand/category/price | Happy | Product updated | "Product updated successfully" | Passed | Smoke check 26 |
| 27 | Delete product without movements | Happy | Product deleted | "Product deleted successfully" | Passed | Smoke check 27 |
| 28 | Edit supplier | Happy | Supplier updated | "Supplier updated successfully" | Passed | Smoke check 28 |
| 29 | Delete supplier | Happy | Supplier deleted | "Supplier deleted successfully" | Passed | Smoke check 29 |
| 30 | PHP syntax check | Happy | No syntax errors | `php -l` clean on all files | Passed | Smoke check 30 |

## Manual checks also recommended

| Check | Expected |
|---|---|
| Resize browser to 375 px width | Navigation wraps, cards stack, tables scroll horizontally |
| Open `login.php` after CSS update | Demo credential cards display; clicking a card fills email and password |
| Log in as admin/staff after CSS update | Header shows a green Admin or mauve Staff role pill |
| Open any management page | Current menu item is highlighted as active |
| Open the dashboard | Live clock updates, KPI values animate, tabs switch panels, low-stock filter works and quick actions match the user role |
| Submit an empty required field | Browser validation blocks submission and shows a prompt |
| Submit movement type IN without supplier | JS blocks first; server also rejects if JS is disabled |
| Start a 3-minute demo using the README script | Shows login, CRUD, live search, stock rules, RBAC and CSRF failure |
| Import `seed.sql` twice | Row counts remain 2 users, 4 categories, 3 suppliers, 8 products, 16 movements |

Result: 30/30 automated checks passed. No known failing functional test.
