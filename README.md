# Full Stack Application - Setup & Execution Guide

## Project Overview
This is a complete full-stack application with:
- **Backend**: CodeIgniter 4 REST API with JWT Authentication
- **Frontend**: React 18 with React Router
- **Database**: MySQL with 1-1 relationship between `auth_user` and `teachers` tables

## Project Structure

```
intern assignment/
├── backend/
│   ├── app/
│   │   ├── Config/
│   │   │   ├── Database.php (Database configuration)
│   │   │   └── Routes.php (API routes)
│   │   ├── Controllers/
│   │   │   ├── AuthController.php (Login/Register)
│   │   │   ├── UserController.php (User operations)
│   │   │   ├── TeacherController.php (Teacher operations)
│   │   │   └── Home.php
│   │   ├── Models/
│   │   │   ├── AuthUserModel.php
│   │   │   └── TeacherModel.php
│   │   ├── Database/
│   │   │   └── Migrations/
│   │   │       ├── 2024-01-01-000001_CreateAuthUserTable.php
│   │   │       └── 2024-01-01-000002_CreateTeachersTable.php
│   │   ├── Libraries/
│   │   │   └── JWT.php (JWT token handling)
│   │   └── Filters/
│   │       ├── AuthFilter.php
│   │       └── CORSFilter.php
│   ├── .env (Environment configuration)
│   ├── composer.json (PHP dependencies)
│
└── frontend/
    ├── src/
    │   ├── api/
    │   │   └── apiClient.js (API service)
    │   ├── pages/
    │   │   ├── Home.js
    │   │   ├── Login.js
    │   │   ├── Register.js
    │   │   └── Dashboard.js
    │   ├── components/
    │   │   └── PrivateRoute.js
    │   ├── styles/
    │   │   ├── Home.css
    │   │   ├── Auth.css
    │   │   ├── Dashboard.css
    │   │   └── App.css
    │   ├── App.js
    │   └── index.js
    ├── public/
    │   └── index.html
    └── package.json

```

---

## Backend Setup (CodeIgniter 4)

### Prerequisites
- PHP 7.4+ or PHP 8.0+
- MySQL 5.7+
- Composer

### Step 1: Install Backend Dependencies

Navigate to the backend folder:
```bash
cd backend
composer install
```

### Step 2: Create Database

Create a MySQL database:
```sql
CREATE DATABASE fullstack_db;
```

### Step 3: Configure Environment

Edit `.env` file in the backend folder:
```
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8000/'
database.default.hostname = localhost
database.default.database = fullstack_db
database.default.username = root
database.default.password = your_password_here
JWT_SECRET_KEY = your-secret-key-change-this-in-production
```

### Step 4: Run Migrations

```bash
php spark migrate
```

This will create two tables:
- `auth_user` - Stores user authentication data
- `teachers` - Stores teacher information (linked to auth_user via user_id)

### Step 5: Start the Server

```bash
php spark serve
```

The backend will be available at: `http://localhost:8000`

---

## Frontend Setup (React)

### Prerequisites
- Node.js 14+ and npm

### Step 1: Install Frontend Dependencies

Navigate to the frontend folder:
```bash
cd frontend
npm install
```

### Step 2: Start Development Server

```bash
npm start
```

The frontend will be available at: `http://localhost:3000`

---

## API Endpoints

### Authentication Endpoints

#### 1. Register User
- **URL**: `POST /api/auth/register`
- **Body**:
```json
{
  "email": "teacher@example.com",
  "first_name": "John",
  "last_name": "Doe",
  "password": "password123",
  "university_name": "University of Example",
  "gender": "Male",
  "year_joined": 2020
}
```
- **Response**:
```json
{
  "message": "User registered successfully",
  "user_id": 1
}
```

#### 2. Login User
- **URL**: `POST /api/auth/login`
- **Body**:
```json
{
  "email": "teacher@example.com",
  "password": "password123"
}
```
- **Response**:
```json
{
  "message": "Login successful",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "user": {
    "id": 1,
    "email": "teacher@example.com",
    "first_name": "John",
    "last_name": "Doe"
  }
}
```

### User Endpoints

#### 3. Create User with Teacher Data
- **URL**: `POST /api/users/create`
- **Body**:
```json
{
  "email": "teacher2@example.com",
  "first_name": "Jane",
  "last_name": "Smith",
  "password": "password123",
  "university_name": "Another University",
  "gender": "Female",
  "year_joined": 2021
}
```
- **Response**:
```json
{
  "message": "User and teacher record created successfully",
  "user_id": 2,
  "teacher_id": 2
}
```

#### 4. Get All Users
- **URL**: `GET /api/users/all`
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
```json
{
  "message": "Users retrieved successfully",
  "data": [
    {
      "id": 1,
      "email": "teacher@example.com",
      "first_name": "John",
      "last_name": "Doe",
      "created_at": "2024-01-15 10:30:00"
    }
  ]
}
```

#### 5. Get Single User with Teacher Data
- **URL**: `GET /api/users/{id}`
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
```json
{
  "message": "User retrieved successfully",
  "data": {
    "id": 1,
    "email": "teacher@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "university_name": "University of Example",
    "gender": "Male",
    "year_joined": 2020
  }
}
```

### Teacher Endpoints

#### 6. Get All Teachers
- **URL**: `GET /api/teachers/all`
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
```json
{
  "message": "Teachers retrieved successfully",
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "email": "teacher@example.com",
      "first_name": "John",
      "last_name": "Doe",
      "university_name": "University of Example",
      "gender": "Male",
      "year_joined": 2020
    }
  ]
}
```

#### 7. Get Single Teacher
- **URL**: `GET /api/teachers/{id}`
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
```json
{
  "message": "Teacher retrieved successfully",
  "data": {
    "id": 1,
    "user_id": 1,
    "email": "teacher@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "university_name": "University of Example",
    "gender": "Male",
    "year_joined": 2020
  }
}
```

---

## Frontend Pages

### 1. Home Page (`/`)
- Welcome page with options to login or register
- Shows login/register buttons if not authenticated
- Shows dashboard button if authenticated

### 2. Register Page (`/register`)
- Form to register new user with teacher information
- Fields: email, first_name, last_name, password, university_name, gender, year_joined
- Validates input and registers user with associated teacher record
- Redirects to login on success

### 3. Login Page (`/login`)
- Form to login with email and password
- Returns JWT token on successful login
- Stores token in localStorage
- Redirects to dashboard on success

### 4. Dashboard Page (`/dashboard`) - Protected
- Accessible only with valid JWT token
- Shows welcome message with user's name
- Two tabs:
  - **Users Tab**: Displays all registered users in a table
  - **Teachers Tab**: Displays all teachers with their information
- Logout button to clear token and return to login

---

## Database Schema

### auth_user Table
```sql
CREATE TABLE auth_user (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255) UNIQUE NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME,
  updated_at DATETIME
);
```

### teachers Table
```sql
CREATE TABLE teachers (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT UNIQUE NOT NULL,
  university_name VARCHAR(255) NOT NULL,
  gender ENUM('Male', 'Female', 'Other') NOT NULL,
  year_joined INT NOT NULL,
  created_at DATETIME,
  updated_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES auth_user(id) ON DELETE CASCADE ON UPDATE CASCADE
);
```

---

## Authentication Flow

1. User registers with email, password, and teacher information
2. Password is hashed using bcrypt
3. User and teacher records created in transaction
4. User logs in with email and password
5. Password verified against hashed password
6. JWT token generated with user data
7. Token sent to frontend and stored in localStorage
8. Token included in Authorization header for protected endpoints
9. Token validated on each protected API request
10. User can view all users and teachers data
11. Logout clears token from localStorage

---

## JWT Token Details

- **Algorithm**: HS256
- **Secret Key**: Configured in .env (JWT_SECRET_KEY)
- **Expiration**: 1 hour (3600 seconds, configurable in .env)
- **Payload**: Contains user id, email, and name

---

## Features Implemented

✅ User Registration with Form Validation
✅ User Login with JWT Token Authentication
✅ Hashed Password Storage (bcrypt)
✅ 1-1 Relationship between Users and Teachers
✅ Single POST API to create both User and Teacher records (with transaction)
✅ Protected API endpoints (require JWT token)
✅ CORS Support for cross-origin requests
✅ React Pages: Home, Register, Login, Dashboard
✅ Data Tables for Users and Teachers
✅ Private Route protection in React
✅ Token-based authentication in frontend
✅ Automatic token refresh on request
✅ Complete API Documentation

---

## Troubleshooting

### Backend Issues

**Error**: Database connection failed
- Check MySQL is running
- Verify credentials in `.env`
- Ensure database exists

**Error**: Migration failed
- Ensure database is created
- Check PHP version is 7.4+
- Run: `php spark migrate --show`

**Error**: JWT token invalid
- Check JWT_SECRET_KEY in `.env`
- Verify token expiration time
- Ensure Authorization header format: `Bearer {token}`

### Frontend Issues

**Error**: API call failed
- Check backend is running on `http://localhost:8000`
- Verify CORS is enabled in backend
- Check browser console for detailed error

**Error**: Not redirecting to dashboard
- Ensure token is stored in localStorage
- Check JWT is valid
- Clear browser localStorage and re-login

---

## Running the Complete Application

### Terminal 1 - Backend
```bash
cd backend
php spark serve
```

### Terminal 2 - Frontend
```bash
cd frontend
npm start
```

Then open your browser:
- Frontend: `http://localhost:3000`
- API Documentation: `http://localhost:8000`

---

## Additional Notes

- All passwords are hashed using PHP's `password_hash()` with BCRYPT algorithm
- All database operations use CodeIgniter's Query Builder for SQL injection prevention
- CORS headers allow requests from any origin (configure for production)
- Timestamps automatically added for all database records
- Input validation on both frontend and backend
- Error messages provided for failed operations
- Transaction support for creating user + teacher records atomically

---

## Production Deployment

Before deploying to production:

1. Change `CI_ENVIRONMENT` to `production` in `.env`
2. Set strong `JWT_SECRET_KEY`
3. Enable `app.forceGlobalSecureRequests = true`
4. Configure proper database credentials
5. Set up HTTPS
6. Restrict CORS origins to specific domains
7. Use environment variables for sensitive data
8. Run database migrations
9. Build React for production: `npm run build`

---

## License

This project is created for learning purposes.
