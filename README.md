<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


-----------------------------------------
# Task Manager App

## Project Overview

This is a simple **Task Manager application** built using **Laravel and Bootstrap**. It allows users to **create, view, edit, and delete tasks**. Each task has the following fields:

- **Title**
- **Description**
- **Due Date**
- **Priority Status** (To-do, Later, Inprogress, Complete)

**Key Features:**

1. Basic **CRUD operations** for tasks.
2. Minimalist and **eye-catching Bootstrap UI**.
3. **Real-time task status updates** using AJAX.
4. Fully **performance-efficient** and lightweight.
5. Optional **Login/Sign-up** (can be added later).

> **Note:** AI assistance was used **only for implementing real-time status updates** using dropdown badges and AJAX.

---

## Project Structure
task-manager/
├── app/
│ ├── Http/
│ │ └── Controllers/
│ │ └── TaskController.php
│ ├── Models/
│ │ └── Task.php
├── database/
│ ├── migrations/
│ │ └── create_tasks_table.php
├── resources/
│ ├── views/
│ │ ├── layout/
│ │ │ ├── app.blade.php
│ │ │ ├── navbar.blade.php
│ │ │ └── footer.blade.php
│ │ ├── tasks/
│ │ │ ├── index.blade.php
│ │ │ ├── create.blade.php
│ │ │ └── edit.blade.php
├── routes/
│ └── web.php
└── README.md

## Routes

| Route                       | Method | Description                  |
|-------------------------------|--------|------------------------------|
| `/`                      | GET    | List all tasks               |
| `/tasks/create`               | GET    | Show create task form        |
| `/tasks`                      | POST   | Store a new task             |
| `/tasks/{task}/edit`          | GET    | Show edit form               |
| `/tasks/{task}`               | PUT    | Update task                  |
| `/tasks/{task}`               | DELETE | Delete task                  |
| `/tasks/{task}/status`        | PUT    | Update task status (AJAX)   |

---

## Database Schema

- `tasks` table fields:

| Column        | Type        | Description                    |
|---------------|------------|--------------------------------|
| id            | integer    | Primary key                    |
| title         | string     | Task title                     |
| description   | text       | Task description               |
| due_date      | date       | Task due date                  |
| task_status   | string     | Task status (To-do/Later/Inprogress/Complete) |
| created_at    | timestamp  | Laravel created timestamp      |
| updated_at    | timestamp  | Laravel updated timestamp      |

---

## UI / Frontend

- Built using **Bootstrap 5**.
- **Tasks displayed as cards** with colored badges for status.
- Badges are **clickable dropdowns** to update status in real-time.
- Buttons for **Edit/Delete** on each task card.
- Responsive and minimalist design with hover effects.


-------------
## Flow of the Application

1. **User visits `/`** – sees all tasks displayed as cards.
2. **Creating a task:**
    - Click **+ New Task**, fill the form, and submit.
    - Task is added to database and listed immediately.
3. **Editing a task:**
    - Click **Edit** on a task card.
    - Update fields in the form and submit.
4. **Deleting a task:**
    - Click **Delete** on a task card.
    - Task is removed from database after confirmation.
5. **Updating task status in real-time:**
    - Click the **status badge**.
    - Select a new status from the dropdown.
    - Status is updated in database via **AJAX** and badge color changes immediately.
    - Other users viewing the page see updated status after reload or via polling (if implemented).

---