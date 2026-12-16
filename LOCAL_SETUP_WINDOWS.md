# Run BMI Calculator on Windows with XAMPP

This guide is for a local learning setup on Windows. Do not use the default XAMPP database account for a public server.

## 1. Install and start XAMPP

1. Install XAMPP from https://www.apachefriends.org/.
2. Open the XAMPP Control Panel.
3. Start **Apache** and **MySQL**.
4. Open http://localhost/phpmyadmin/.

## 2. Put the project in the web folder

1. Download the repository ZIP from GitHub and extract it.
2. Copy the `BMI-Calculator` folder into your XAMPP `htdocs` folder. A typical path is `C:\\xampp\\htdocs\\BMI-Calculator`.

## 3. Create the database

1. In phpMyAdmin, open the **Import** tab.
2. Choose the project's `schema.sql` file.
3. Click **Import** / **Go**.
4. Confirm that the `bmi_db` database and `bmi_records` table were created.

The local defaults in `save_data.php` use MySQL on `localhost`, database `bmi_db`, user `root` and an empty password. These defaults are only for a standard local XAMPP setup. If your MySQL account differs, configure `DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASS` in the PHP server environment.

## 4. Open the application

Visit http://localhost/BMI-Calculator/one.html.

Enter a height and weight and check that the browser displays a result and the server reports whether the record was saved.

## 5. Troubleshooting

- **Apache does not start:** another program may already use port 80. Check the XAMPP logs or configure Apache to use another port.
- **MySQL does not start:** check whether another MySQL service is already running.
- **Database save fails:** confirm MySQL is running and the database/table names match `schema.sql`.
- **PHP extension error:** ensure the MySQLi extension is enabled in the PHP installation used by Apache.

## Important

This demo stores health-related measurements without user accounts, a consent workflow or an application-layer encryption design. Use sample values only; do not store sensitive personal health records.
