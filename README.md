# Library Management Project

A simple PHP-based library management system that lets you add, edit, delete, and view books.

## Features

- Add new books
- Edit existing books
- Delete books
- View book list
- Uses a MySQL database

## Files

- `index.php` - Main page / book list
- `add_book.php` - Book creation form
- `edit.php` - Edit book form
- `delete.php` - Delete book record
- `view_books.php` - View books details
- `db_connect.php` - Database connection
- `database.sql` - Database schema and sample setup
- `assets/css/style.css` - Stylesheet

## Setup

1. Install XAMPP or another PHP/MySQL environment.
2. Copy the project folder to your web server root (for example, `htdocs/library`).
3. Start Apache and MySQL.
4. Create a database in phpMyAdmin.
5. Import `database.sql` to create the required table.
6. Update `db_connect.php` with your database credentials.
7. Open `http://localhost/library/index.php` in your browser.

## Database

The `database.sql` file contains the SQL schema required for the books table.

## Notes

- Make sure `db_connect.php` has the correct username, password, and database name.
- This project is intended for local development and learning purposes.
