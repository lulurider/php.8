# Workshop 8 - CRUD Application with MVC Architecture and Blade Templates

## Setup Instructions

### 1. Database Setup
Run the SQL script in `setup.sql` to create the employees table:
```sql
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    title VARCHAR(100),
    skills TEXT
);
```

### 2. Install Dependencies
Install the Blade template engine using Composer:
```bash
composer install
```

Or if composer is not installed globally:
```bash
php composer.phar install
```

### 3. Configure Database
Edit `db.php` and update the database credentials:
- Database name: `school_db` (or your database name)
- Username: `root` (or your MySQL username)
- Password: (your MySQL password)

### 4. Cache Permissions
The cache folder has been set to 777 permissions. If you need to reset it:
```bash
chmod 777 cache
```

## Project Structure

```
weeks/
├── app/
│   ├── controllers/
│   │   └── employee_controller.php
│   ├── models/
│   │   └── employee.php
│   └── views/
│       ├── layout.blade.php
│       └── employee/
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── index.blade.php
├── cache/
├── db.php
├── index.php
├── composer.json
├── setup.sql
└── README.md
```

## Usage

1. Start your XAMPP Apache and MySQL servers
2. Navigate to: `http://localhost/weeks/index.php`
3. Use the application to:
   - View all employees (index page)
   - Add new employees (Create)
   - Edit existing employees (Edit)
   - Delete employees (Delete)

## Screenshots (SS)

Add your screenshots into the `screenshots/` folder with these names (recommended), then they will appear here:

### Home / Employee List

![Home - Employee List](screenshots/1-home.png)

### Create Employee

![Create Employee](screenshots/2-create.png)

### Edit Employee

![Edit Employee](screenshots/3-edit.png)

## Features

- MVC Architecture (Model-View-Controller)
- Blade Template Engine for views
- CRUD operations (Create, Read, Update, Delete)
- Employee management with name, title, and skills
