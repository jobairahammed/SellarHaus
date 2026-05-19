<p align="center">
    <img src="public/images/logo.png" width="120" alt="SellarHaus Logo">
</p>

<h1 align="center">SellarHaus</h1>

<p align="center">
    A Laravel-based web application project.
</p>

---

# 📌 Requirements

Before running this project, make sure the following software is installed on your machine:

## Required Software

- PHP >= 8.x
- Composer
- MySQL / MariaDB
- XAMPP (Recommended)
- Git
- Node.js & NPM (Optional for frontend assets)

---

# ⚙️ Installation Process

## Step 1: Install XAMPP

Download and install XAMPP from:

- https://www.apachefriends.org/

After installation:

- Start **Apache**
- Start **MySQL**

---

## Step 2: Install Composer

Download Composer from:

- https://getcomposer.org/

Verify installation:

```bash
composer -V
```

---

## Step 3: Install Git

Download Git from:

- https://git-scm.com/

Verify installation:

```bash
git --version
```

---

# 📥 Clone the Project

Open terminal / CMD and go to your `htdocs` directory:

```bash
cd C:\xampp\htdocs
```

Now clone the repository:

```bash
git clone https://github.com/your-username/sellarhaus.git
```

Then move into the project folder:

```bash
cd sellarhaus
```

---

# 📦 Install Laravel Dependencies

Run the following command:

```bash
composer install
```

If the project uses frontend assets:

```bash
npm install
```

---

# 🔑 Environment Setup

Copy `.env.example` file:

```bash
copy .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

# 🗄️ Database Setup

1. Create a database in phpMyAdmin
2. Open `.env`
3. Update database credentials:

```env
DB_DATABASE=macs_db
DB_USERNAME=root
DB_PASSWORD=
```

Run migration:

```bash
php artisan migrate
```

---

# 🚀 Run the Project

Since the project is inside `htdocs`, you can run the project in 2 ways.

---

# ✅ Way 1: Using Laravel Artisan Server

Run:

```bash
php artisan serve
```

Then open:

```text
http://127.0.0.1:8000
```

---

# ✅ Way 2: Using XAMPP Localhost

Make sure Apache & MySQL are running in XAMPP.

Then open:

```text
http://localhost/sellarhaus/public
```

---

# 📁 Project Structure

```text
sellarhaus/
│
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
└── tests/
```

---

# 🛠️ Useful Laravel Commands

## Run Server

```bash
php artisan serve
```

## Run Migration

```bash
php artisan migrate
```

## Clear Cache

```bash
php artisan optimize:clear
```

## Create Controller

```bash
php artisan make:controller ControllerName
```

---

# 📖 About Laravel

Laravel is a powerful PHP framework with elegant syntax and developer-friendly tools for building modern web applications.

Official Documentation:

- https://laravel.com/docs

---

# 👨‍💻 Developed By

**Jobair Ahammed Tusher**

---

# 📄 License

This project is licensed for educational and personal use only.

You are allowed to:
- Use
- Modify
- Share
- Distribute

But commercial use of this project or its source code is strictly prohibited without permission from the author.