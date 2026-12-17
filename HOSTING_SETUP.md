# Free PHP Hosting Setup

This project requires **PHP 8+ with MySQLi** and a **MySQL/MariaDB** database. A static-only host cannot run `save_data.php`.

## Before deployment

1. Create a free account with a PHP/MySQL host that supports PHP 8+ and MySQL.
2. Create a MySQL database in the hosting control panel.
3. Note the database host, database name, username, and password shown by the host. Shared hosts often add an account prefix to the database name and username.
4. Open the database manager (usually phpMyAdmin) and import `schema.sql`. If the host does not permit `CREATE DATABASE`, remove the first two `CREATE DATABASE` / `USE bmi_db` statements and import the remaining `CREATE TABLE` statement into the database you created.
5. Copy `config.example.php` to `config.local.php` on the server. Edit the four values with the exact database details from the hosting panel. Do not upload real credentials to GitHub.
6. Upload the project files to the hosting web root (often `htdocs` or `public_html`). Keep `index.php`, `one.html`, `style.css`, `script.js`, and `save_data.php` together.
7. Open your domain. The root `index.php` loads the existing calculator.
8. Test one sample calculation and verify the response says the record was saved. Then inspect the `bmi_records` table in phpMyAdmin.

## Security and privacy

- Keep `config.local.php` out of Git and do not share its contents.
- Use a dedicated database account with access only to this project's database.
- Use sample measurements only. This learning project does not provide user accounts, consent, a data deletion interface, or medical-grade privacy controls.
- Use HTTPS when the host provides it.

## Troubleshooting

- **500 / database save error:** verify the host, database name, username, password, and that the MySQLi extension is enabled.
- **Calculator opens but save fails:** confirm that the `bmi_records` table exists in the selected database.
- **Blank domain root:** confirm `index.php` is in the actual web root and PHP is enabled.
