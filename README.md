# PHP Todo App

A simple, clean Todo application built with **PHP** and **PostgreSQL**.

## Features

- Create, read, update, and delete todos
- Toggle completion status
- Priority levels (Low, Medium, High)
- Filter by status (All / Pending / Completed)
- Stats dashboard (Total, Pending, Completed)
- JSON API for programmatic access
- Responsive design
- 15 pre-loaded dummy todos

## Project Structure

```
php-tdo/
├── assets/css/style.css    # Stylesheet
├── config/database.php     # Database configuration
├── database/
│   ├── schema.sql          # Table creation SQL
│   └── seed.sql            # Dummy data
├── src/
│   ├── Database.php        # PDO connection (singleton)
│   └── Todo.php            # Todo model with CRUD
├── api.php                 # JSON API endpoints
├── index.php               # Main web interface
├── setup.php               # DB setup & seed script
└── README.md
```

## Prerequisites

- **PHP 8.0+** with `pdo_pgsql` extension
- **PostgreSQL 12+**

## Setup

### 1. Create the database

```bash
createdb php_todo
# or via psql:
psql -U postgres -c "CREATE DATABASE php_todo;"
```

### 2. Configure database credentials

Edit `config/database.php` or use environment variables:

```bash
export DB_HOST=localhost
export DB_PORT=5432
export DB_NAME=php_todo
export DB_USER=postgres
export DB_PASS=your_password
```

### 3. Run the setup script

```bash
php setup.php
```

This creates the table and inserts 15 dummy todos.

### 4. Start the development server

```bash
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

## API Endpoints

| Action   | Method | URL                                  |
| -------- | ------ | ------------------------------------ |
| List     | GET    | `api.php?action=list`                |
| Filter   | GET    | `api.php?action=list&filter=pending` |
| Get one  | GET    | `api.php?action=get&id=1`            |
| Create   | POST   | `api.php?action=create`              |
| Update   | POST   | `api.php?action=update`              |
| Toggle   | POST   | `api.php?action=toggle`              |
| Delete   | POST   | `api.php?action=delete`              |
| Stats    | GET    | `api.php?action=stats`               |

### Example: Create a todo via API

```bash
curl -X POST "http://localhost:8000/api.php?action=create" \
  -d "title=Learn PostgreSQL&description=Read the docs&priority=high"
```

## License

MIT
