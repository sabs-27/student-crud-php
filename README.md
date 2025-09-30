# Student CRUD API (PHP + MySQL)

This is a simple REST API project using PHP and MySQL.

## Setup
1. Copy folder `student_api` into `htdocs` (XAMPP).
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin → import `student_system.sql`.

## API Endpoints

- Get all students: GET http://localhost/student_api/students.php
- Get one student: GET http://localhost/student_api/students.php?id=1

- Add a student: POST http://localhost/student_api/students.php
  Body (JSON):
  {
    "name": "Alice",
    "date_of_birth": "2001-05-10",
    "intake_class": "2023A",
    "department_id": 1
  }

- Update a student: PUT http://localhost/student_api/students.php
  Body (JSON):
  {
    "id": 1,
    "name": "Alice Updated",
    "date_of_birth": "2001-05-10",
    "intake_class": "2023B",
    "department_id": 2
  }

- Delete a student: DELETE http://localhost/student_api/students.php?id=1

## Testing
Use Postman to test GET, POST, PUT, DELETE.

## Push to GitHub
Open terminal in this folder and run:

git init  
git add .  
git commit -m "Student CRUD API"  
git branch -M main  
git remote add origin https://github.com/YOUR_USERNAME/student-crud-php.git  
git push -u origin main
