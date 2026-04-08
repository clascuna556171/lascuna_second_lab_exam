# To-Do List with Categories

A simple Laravel-based to-do list app with task categories and Done/Pending status filters.

## Features
- Create, read, update, and delete tasks
- Organize tasks by category
- Mark tasks as Done or Pending
- Filter tasks by status (All, Pending, Done)

## Requirements
- PHP 8.3+
- MySQL/MariaDB
- Laravel 13
- Composer

## Setup

1. Clone the repository
```bash
git clone https://github.com/clascuna556171/lascuna_second_lab_exam.git
cd lascuna_second_lab_exam
```

2. Install dependencies
```bash
composer install
```

3. Create `.env` file
```bash
cp .env.example .env
```

4. Generate app key
```bash
php artisan key:generate
```

5. Configure database in `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=notepad_lascuna
DB_USERNAME=root
DB_PASSWORD=
```

6. Run migrations
```bash
php artisan migrate
```

7. Start the dev server
```bash
php artisan serve
```

## How to Use

After starting the app with `php artisan serve`, type this URL in your browser:

```
http://127.0.0.1:8000/notes
```

Then you can:
- Click "New Task" to create a task
- Enter title, category, and task details
- Check "Mark as Done" to mark a task complete
- Use filter buttons (All, Pending, Done) to view tasks by status
- Click "Edit" to update a task
- Click "Delete" to remove a task

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
