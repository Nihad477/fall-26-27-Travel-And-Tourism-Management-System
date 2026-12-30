# TRAVESTRO - Tourism & Tourist Management System

CSC 3215 Web Technologies - Project Prototype 2 (Fall 2026-27)

TRAVESTRO connects **travellers**, **tour guides**, **hotel and transport service providers** and an **admin**.
Prototype 2 is written in **procedural PHP** with **MySQL** in the **MVC** pattern, and runs on XAMPP.

> Work in progress: the full README (features, API list, screenshots) is finished on Day 6.

## How to run (XAMPP)

1. Clone the repository into `C:\xampp\htdocs` with the folder name `travestro`:
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/Nihad477/fall-26-27-Travel-And-Tourism-Management-System.git travestro
   ```
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, choose **Import**, pick `database/travestro.sql` and press **Import**.
   Importing again resets all sample data.
4. In the `config` folder, copy `config.example.php` and name the copy `config.php`.
   Change the values only if your MySQL user or password is different.
5. Open `http://localhost/travestro`.

## Sample accounts

| Role | Username | Password | Status |
|---|---|---|---|
| Admin | `admin` | `travestro1` | Active |
| Traveller | `traveler` | `traveler1` | Active |
| Traveller | `tarannum` | `tarannum1` | Active |
| Tour Guide | `guide` | `guide1234` | Active |
| Service Provider | `provider` | `provider1` | Active |
| Tour Guide | `mehedi_guide` | `guide1234` | Pending |
| Service Provider | `whiteorchid` | `provider1` | Pending |

## Folder structure

```
travestro/
├── index.php          the only entry point: index.php?page=NAME
├── .htaccess          blocks the code folders, no folder listings
├── config/            settings (config.php stays out of Git), MySQL connection, startup + error log
├── helpers/           session, CSRF, cookie, validation, menus, API functions
├── controllers/       one file per role: read the request, call models, pick a view
├── models/            all SQL (prepared statements)
├── views/             HTML only: partials/, errors/, home/, auth/, admin/, traveller/, guide/, provider/
├── api/               PHP files that answer with JSON
├── css/style.css
├── js/                common.js + one file per page
├── images/
├── database/travestro.sql
├── logs/              error.log (not in Git)
└── docs/              ER diagram, screenshots, CO3/CO4 forms
```

## Database

21 tables with foreign keys. See `docs/er-diagram.png`.

## Team

| Member | Role in the system |
|---|---|
| B M NIHAD ALIM (Leader) (23-55295-3) | Admin, foundation, database |
| MOHAMMAD AQIL SHAFIYEE (24-57523-2) | Traveller + home page |
| KARIMA KHATUN (22-48939-3) | Tour Guide + sign in |
| TARANNUM AFRIN AFIA (23-55324-3) | Service Provider + sign up |