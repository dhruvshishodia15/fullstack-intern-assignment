# Postman API Testing Guide

## Import Instructions
1. Create new Postman Collection named "Full Stack API"
2. Create environment variable `base_url` = `http://localhost:8000/api`
3. Create environment variable `token` = (empty, will be set after login)

## Test Cases

### 1. Register New User
```
POST {{base_url}}/auth/register
Content-Type: application/x-www-form-urlencoded

email=teacher1@example.com
first_name=John
last_name=Doe
password=password123
university_name=Harvard University
gender=Male
year_joined=2020
```

Expected Response (201):
```json
{
  "message": "User registered successfully",
  "user_id": 1
}
```

### 2. Login User
```
POST {{base_url}}/auth/login
Content-Type: application/x-www-form-urlencoded

email=teacher1@example.com
password=password123
```

Expected Response (200):
```json
{
  "message": "Login successful",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "user": {
    "id": 1,
    "email": "teacher1@example.com",
    "first_name": "John",
    "last_name": "Doe"
  }
}
```

**Action**: Copy the token and set it as `token` environment variable

### 3. Create User with Teacher Data
```
POST {{base_url}}/users/create
Content-Type: application/x-www-form-urlencoded
Authorization: Bearer {{token}}

email=teacher2@example.com
first_name=Jane
last_name=Smith
password=password123
university_name=MIT
gender=Female
year_joined=2021
```

Expected Response (201):
```json
{
  "message": "User and teacher record created successfully",
  "user_id": 2,
  "teacher_id": 2
}
```

### 4. Get All Users
```
GET {{base_url}}/users/all
Authorization: Bearer {{token}}
```

Expected Response (200):
```json
{
  "message": "Users retrieved successfully",
  "data": [
    {
      "id": 1,
      "email": "teacher1@example.com",
      "first_name": "John",
      "last_name": "Doe",
      "created_at": "2024-01-15 10:30:00"
    }
  ]
}
```

### 5. Get User with Teacher Data
```
GET {{base_url}}/users/1
Authorization: Bearer {{token}}
```

Expected Response (200):
```json
{
  "message": "User retrieved successfully",
  "data": {
    "id": 1,
    "email": "teacher1@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "university_name": "Harvard University",
    "gender": "Male",
    "year_joined": 2020
  }
}
```

### 6. Get All Teachers
```
GET {{base_url}}/teachers/all
Authorization: Bearer {{token}}
```

Expected Response (200):
```json
{
  "message": "Teachers retrieved successfully",
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "email": "teacher1@example.com",
      "first_name": "John",
      "last_name": "Doe",
      "university_name": "Harvard University",
      "gender": "Male",
      "year_joined": 2020
    }
  ]
}
```

### 7. Get Single Teacher
```
GET {{base_url}}/teachers/1
Authorization: Bearer {{token}}
```

Expected Response (200):
```json
{
  "message": "Teacher retrieved successfully",
  "data": {
    "id": 1,
    "user_id": 1,
    "email": "teacher1@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "university_name": "Harvard University",
    "gender": "Male",
    "year_joined": 2020
  }
}
```

## Error Test Cases

### Invalid Email Format
```
POST {{base_url}}/auth/register
Content-Type: application/x-www-form-urlencoded

email=invalidemail
first_name=John
last_name=Doe
password=password123
university_name=University
gender=Male
year_joined=2020
```

Expected Response (400):
```json
{
  "message": "Validation failed",
  "errors": {
    "email": "The email field must contain a valid email address"
  }
}
```

### Invalid Login
```
POST {{base_url}}/auth/login
Content-Type: application/x-www-form-urlencoded

email=nonexistent@example.com
password=wrongpassword
```

Expected Response (401):
```json
{
  "message": "Invalid email or password"
}
```

### Missing Token
```
GET {{base_url}}/users/all
```

Expected Response (401):
```json
{
  "message": "No token provided"
}
```

### Invalid Token
```
GET {{base_url}}/users/all
Authorization: Bearer invalid_token_here
```

Expected Response (401):
```json
{
  "message": "Invalid or expired token"
}
```
