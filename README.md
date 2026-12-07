# CPIT405 Lab 8 — PHP and MariaDB

**Student:** Osama Mazhud Alghamdi  
**Student ID:** 2336767

Based on the course's [Lab 10](https://cpit405.gitlab.io/labs/lab-10/), renumbered as Lab 8.

## Exercises

- `power.php`: a two-parameter iterative power function with integer exponents, including zero and negative exponents. The convention is 0^0 = 1.
- `demo.php`: **provisional only** — a PHP form-handling example. The source diagram could not be retrieved, so the required diagram translation is not verified or completed.
- `databases.php`: MariaDB connection using PDO and the `SHOW DATABASES;` query. Only databases visible to the configured account are listed.

## Local testing

Requirements: PHP 8+, PDO MySQL (`pdo_mysql`), and a running MariaDB server. Apache is also suitable, including XAMPP.

The connection uses environment variables `DB_HOST`, `DB_PORT`, `DB_USER`, and `DB_PASSWORD`. Local defaults are `127.0.0.1`, `3306`, `root`, and an empty password (typical for a fresh local XAMPP setup). Set the variables to your actual settings if different. Do not commit database passwords.

From the project folder, run:

```sh
php -S localhost:8000
```

Open `http://localhost:8000`. Alternatively, place the folder in XAMPP's `htdocs`, start Apache and MySQL/MariaDB, and open `http://localhost/CPIT405Lab8/`.

Power unit tests:

```sh
php tests/power-test.php
```

## Scope and verification

The lab assessment is separate from the course-project homework. The homework requires the existing project's source files, database schema, and project documents, which are not part of this standalone implementation. The live MariaDB query could not be tested in the implementation environment because MariaDB and the PDO MySQL driver were unavailable.
