# Queueless College Cafeteria — PHP & MySQL Mini Project

A simple web app that lets students pre-order food from the cafeteria online
(no queue) and lets the cafeteria admin manage the menu and order status.

## 1. Setup (XAMPP / WAMP / MAMP)

1. Install XAMPP (or WAMP). Start **Apache** and **MySQL** from the control panel.
2. Copy the whole `cafeteria` folder into your server's web root:
   - XAMPP (Windows): `C:\xampp\htdocs\cafeteria`
   - XAMPP (Linux): `/opt/lampp/htdocs/cafeteria`
   - MAMP (Mac): `/Applications/MAMP/htdocs/cafeteria`
3. Open **phpMyAdmin** (usually `http://localhost/phpmyadmin`).
4. Click **Import**, choose the file `database.sql` from this project, and click **Go**.
   This creates the `cafeteria_db` database with two tables and some sample menu items.
5. Open `db_connect.php` and check the credentials match your MySQL setup
   (default XAMPP: user `root`, password empty — usually no change needed).
6. Visit `http://localhost/cafeteria/` in your browser. Done!

## 2. Project Structure

```
cafeteria/
├── database.sql        -> run this in phpMyAdmin first
├── db_connect.php       -> single shared DB connection (used by every page)
├── css/style.css        -> all styling
├── index.php             -> home page
│
├── STUDENT SIDE (orders)
├── menu.php              -> READ: view available food items
├── place_order.php       -> CREATE: place a new order
├── my_orders.php          -> READ: view your orders (search by roll no)
├── edit_order.php        -> UPDATE: change quantity of a pending order
├── delete_order.php      -> DELETE: cancel a pending order
│
└── ADMIN SIDE (menu + order management)
    ├── admin.php          -> dashboard: lists menu items + recent orders
    ├── add_item.php       -> CREATE: add a new menu item
    ├── edit_item.php      -> UPDATE: edit an existing menu item
    ├── delete_item.php    -> DELETE: remove a menu item
    └── update_status.php -> UPDATE: change an order's status
```

## 3. Database Design

Two tables, linked by a foreign key:

**menu_items** — the food items the cafeteria sells
| Column | Type | Notes |
|---|---|---|
| item_id | INT (PK, auto) | |
| item_name | VARCHAR(100) | |
| category | VARCHAR(50) | e.g. Snacks, Lunch |
| price | DECIMAL(6,2) | |
| availability | ENUM | Available / Not Available |

**orders** — every order a student places
| Column | Type | Notes |
|---|---|---|
| order_id | INT (PK, auto) | |
| student_name | VARCHAR(100) | |
| roll_no | VARCHAR(20) | used to look up "my orders" |
| item_id | INT (FK -> menu_items) | which item was ordered |
| quantity | INT | |
| total_price | DECIMAL(8,2) | price × quantity, calculated in PHP |
| order_status | ENUM | Preparing / Ready for Pickup / Completed |
| order_time | DATETIME | auto-filled when order is created |

The foreign key (`item_id`) is why `delete_item.php` can fail on purpose —
MySQL blocks deleting a menu item that still has orders pointing to it.
That's a real example of database-level error handling, worth mentioning in your viva.

## 4. How each CRUD operation maps to marks

- **DB Design & Connectivity (5 marks):** `database.sql` (schema with a foreign key)
  + `db_connect.php` (single connection file with `die()` on failure), reused via `include` everywhere.
- **CRUD Operations (5 marks):**
  - Create → `place_order.php` (student), `add_item.php` (admin)
  - Read → `menu.php`, `my_orders.php`, `admin.php`
  - Update → `edit_order.php`, `edit_item.php`, `update_status.php`
  - Delete → `delete_order.php`, `delete_item.php`
- **Validation & Error Handling (5 marks):**
  - PHP-side validation (empty checks, `preg_match` for name/roll no, `is_numeric`/`ctype_digit`
    for numbers, range checks) in every Create/Update form, with errors shown back to the user.
  - `mysqli_prepare()` + bound parameters everywhere (prevents SQL injection — good point to mention).
  - Every DB call checks for failure (`if (!$result)` / `if (!mysqli_stmt_execute(...))`)
    and shows a friendly message instead of a blank crash page.
- **UI Design & Functionality (5 marks):** one shared `style.css`, consistent navbar,
  card-based menu grid, status badges (color-coded), simple forms.

## 5. Suggested demo flow for your presentation

1. Show `database.sql` briefly — explain the two tables and the foreign key.
2. Open `menu.php` — show the food cards (READ).
3. Click "Order Now" → fill the form → try submitting empty/invalid values first
   to show validation → then submit correctly (CREATE).
4. Go to "My Orders", search by the roll number you used → show the order (READ).
5. Click "Edit" → change quantity → show total price recalculates (UPDATE).
6. Click "Cancel" → show it disappears (DELETE).
7. Go to Admin Panel → add a new menu item (CREATE), edit an existing one (UPDATE),
   try deleting an item that has orders to show the friendly FK error (error handling),
   then change an order's status dropdown (UPDATE) and show it reflects in "My Orders".

## Notes

- There's no login system — kept out on purpose to keep the project focused on
  CRUD + validation, which is what's being graded. You can mention this as a
  possible future enhancement if asked.
- All queries use **prepared statements** (`mysqli_prepare` + `bind_param`) instead
  of directly inserting `$_POST` into SQL strings — this prevents SQL injection.
