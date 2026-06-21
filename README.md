# PeopleHub HR — PHP RBAC HR Management System

A self-contained PHP + SQLite HR application with **dynamic role-based access control (RBAC)**.
HR can fully customise what each role is allowed to do, employees get self-service tools, and
managers see their team's live status. No framework, no Composer dependencies — just PHP 8 and SQLite.

## Features

- **Dynamic RBAC** — every page and every menu item is gated by a permission. HR can toggle
  permissions per role from a UI, and the change applies to everyone in that role immediately.
- **HR-only permission customisation** — only roles with `permission.manage` (HR by default) can edit the matrix.
- **Tabbed employee create/edit** — *Basic Details*, *Account Details*, and *Credentials & Role*
  (username, password, role and manager assignment), all validated with **jQuery Validation**.
- **Password policy** — min length + upper/lower/digit/symbol, enforced **both** in the browser
  (live hints) and server-side.
- **Role experiences**
  - *Employee*: attendance check-in/out, leave apply, timesheet, view payslips.
  - *Manager*: team dashboard (attendance, weekly hours, performance signal, pending leave) + leave approval.
  - *HR*: employee CRUD, payroll generation, leave approval, and permission management.
- **Security**: CSRF tokens on all POST forms, prepared statements everywhere, hashed passwords (`password_hash`).

## Requirements

- PHP 8.0+ with the `pdo_sqlite` extension (bundled with most PHP installs).

## Quick start

```bash
# 1. Build the database and seed demo data
php database/migrate.php --fresh

# 2. Run the built-in PHP server from the public/ directory
php -S localhost:8000 -t public

# 3. Open the app
open http://localhost:8000
```

## Demo accounts

| Role     | Username   | Password       |
|----------|------------|----------------|
| HR       | `hr`       | `Hr@12345`     |
| Manager  | `manager`  | `Manager@123`  |
| Employee | `employee` | `Employee@123` |
| Employee | `sara`     | `Sara@1234`    |

## Project layout

```
config/         App configuration + password policy
database/       schema.sql + migrate.php (schema build & seed)
public/         Front controller (index.php) + assets (vendored jQuery/Bootstrap)
src/            Database, Auth, Rbac, helpers, autoloader, Controllers/
views/          PHP templates (layout, dashboard, employees, payroll, …)
storage/        SQLite database file (generated, git-ignored)
```

## How RBAC works

Permissions live in `src/Rbac.php::CATALOGUE`. Each role has a set of permission keys in
`role_permissions`. On login the user's permission keys are cached in the session; `Auth::can('key')`
guards controllers (`require_permission()`) and builds the sidebar (`nav_items()`). HR edits the
mapping from **Roles & Permissions**, which rewrites `role_permissions` for that role.
