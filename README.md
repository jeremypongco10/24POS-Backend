# 24POS Backend

Back-office web app for the 24POS point-of-sale system: item and stock maintenance, purchasing and receiving, promos, inquiries and sales reports.

## Stack

- PHP 5 with the `mssql_*` extension (runs under WAMP)
- Microsoft SQL Server
- Lumino / Bootstrap UI, jQuery
- FPDF 1.7 for printable reports

## Setup

1. Copy the project into the web root, e.g. `C:\wamp\www\POS SYSTEM\`.
2. Copy `dbconfig/config.example.php` to `dbconfig/config.php` and enter the SQL Server name, user, password and database.
3. Open `http://localhost/POS%20SYSTEM/modules/login.php` and log in with an Employee ID and PIN.

`dbconfig/config.php` is in `.gitignore`, so database credentials are never committed.

## Layout

| Folder | Contents |
|---|---|
| `modules/` | All screens. `MainMenu.php` is the shell; each screen loads into its frame. Reports follow a 3-file pattern: `X.php` (filters), `X2.php` (on-screen report), `XGen.php` / `XReportGen.php` (PDF). |
| `dbconfig/` | Database connection (`config.php`, not in git). |
| `fpdf/` | FPDF library. |
| `media/`, `css/`, `includes/` | Styles, scripts and shared assets. |

## Help

End-user help for every screen is built in: **Help** in the side menu (`modules/Help.php`).
