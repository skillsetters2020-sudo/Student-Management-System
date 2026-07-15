# Student Management System - PHP + MySQL CRUD REST API

Simple REST API bana hai jo PHP aur MySQL use kar ke Student records par
CRUD (Create, Read, Update, Delete) operations perform karta hai. Sath
mein ek chota HTML/CSS/JS frontend bhi hai jo isi API se connect hota hai.

## Project Structure

```
php-crud-api/
│
├── api/
│   ├── db.php          -> database connection
│   └── students.php     -> main CRUD API file (GET, POST, PUT, DELETE)
│
├── frontend/
│   ├── index.html       -> bonus frontend UI
│   ├── style.css
│   └── script.js
│
├── database.sql         -> database + table create karne ke liye
└── README.md
```

## Setup

1. XAMPP / WAMP / Laragon (ya koi bhi PHP+MySQL server) install karein.
2. `php-crud-api` folder ko apne server ke `htdocs` (XAMPP) ya `www`
   (WAMP/Laragon) folder mein copy karein.
3. phpMyAdmin khol kar `database.sql` file import karein — ye
   `student_management` database aur `users` table bana dega, sath
   3 sample records bhi insert ho jayenge.
4. `api/db.php` mein apni MySQL credentials check kar lein (default
   XAMPP ke liye user `root` aur password khali hi hota hai, so kuch
   change karne ki zarurat nahi honi chahiye).

## API Endpoints

Base URL: `http://localhost/php-crud-api/api/students.php`

| Operation           | Method | Endpoint                          |
|---------------------|--------|------------------------------------|
| Create record       | POST   | `/students.php`                   |
| Get all records     | GET    | `/students.php`                   |
| Get single record   | GET    | `/students.php?id=1`              |
| Update record        | PUT    | `/students.php?id=1`              |
| Delete record        | DELETE | `/students.php?id=1`              |

### Sample Request Body (POST / PUT)

```json
{
    "name": "Ahmed Raza",
    "email": "ahmed.raza@example.com",
    "age": 22,
    "city": "Jhang"
}
```

### Sample Success Response

```json
{
    "status": true,
    "message": "Record created successfully",
    "data": {
        "id": 4,
        "name": "Ahmed Raza",
        "email": "ahmed.raza@example.com",
        "age": 22,
        "city": "Jhang",
        "created_at": "2026-07-15 10:20:00"
    }
}
```

### Sample Error Response

```json
{
    "status": false,
    "message": "Record not found"
}
```

## Notes

- Sari SQL queries prepared statements se likhi gayi hain (SQL injection
  se bachne ke liye).
- Har request par proper HTTP status code return hota hai
  (200, 201, 400, 404, 405, 409, 500).
- `db.php` mein connection details separate rakhi gayi hain taake
  agar server change ho to sirf ek jagah update karna pare.

## Bonus Frontend

`frontend/index.html` khol kar (isay bhi wohi PHP server se access
karein, direct double-click se nahi kholna) students add, view, update
aur delete kiye ja sakte hain. `frontend/script.js` mein `API_URL`
variable ko apne setup ke mutabiq adjust kar lein.
