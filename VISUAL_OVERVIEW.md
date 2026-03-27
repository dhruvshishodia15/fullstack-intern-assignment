# 📊 Full Stack Application - Visual Overview

## 🏗️ Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                      USER BROWSER (PORT 3000)                    │
│                        React Frontend                            │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │                      React Router                           │ │
│  │  ┌──────────────┐ ┌──────────────┐ ┌──────────────────┐   │ │
│  │  │ Home Page    │ │ Auth Pages   │ │ Protected Pages  │   │ │
│  │  │ (/)          │ │ (Register)   │ │ (Dashboard)      │   │ │
│  │  │              │ │ (Login)      │ │ - Users Table    │   │ │
│  │  │ - Navigate   │ │ - Forms      │ │ - Teachers Table │   │ │
│  │  │ - Check Auth │ │ - Validation │ │ - Logout Btn     │   │ │
│  │  └──────────────┘ └──────────────┘ └──────────────────┘   │ │
│  │         ↓              ↓                    ↓               │ │
│  │  ┌────────────────────────────────────────────────────┐    │ │
│  │  │      Axios HTTP Client (with Interceptors)         │    │ │
│  │  │  - Adds JWT token to all requests                  │    │ │
│  │  │  - Handles errors globally                         │    │ │
│  │  └────────────────────────────────────────────────────┘    │ │
│  └────────────────────────────────────────────────────────────┘ │
└──────────────────────────┬─────────────────────────────────────┘
                           │ HTTP Requests
                           │ (With JWT Token)
                           ↓
        ┌──────────────────────────────────────────────────┐
        │   CodeIgniter API Server (PORT 8000)             │
        │             Backend                              │
        │  ┌──────────────────────────────────────────┐   │
        │  │          CORS Filter                      │   │
        │  │   (Allow cross-origin requests)          │   │
        │  └────────────────────┬─────────────────────┘   │
        │                       ↓                          │
        │  ┌──────────────────────────────────────────┐   │
        │  │      Route Handler / Dispatcher          │   │
        │  │   (Routes.php defines endpoints)         │   │
        │  └────────────────────┬─────────────────────┘   │
        │                       ↓                          │
        │  ┌──────────────────────────────────────────┐   │
        │  │    Auth Filter (Protected Routes)        │   │
        │  │  - Validate JWT token                    │   │
        │  │  - Extract user data                     │   │
        │  │  - Return 401 if invalid                 │   │
        │  └────────────────────┬─────────────────────┘   │
        │                       ↓                          │
        │  ┌──────────────────────────────────────────┐   │
        │  │         Controllers                       │   │
        │  │  ┌──────────────┐ ┌──────────────────┐  │   │
        │  │  │ Auth         │ │ User Controller  │  │   │
        │  │  │ - Register   │ │ - Create user    │  │   │
        │  │  │ - Login      │ │ - Create teacher │  │   │
        │  │  │ - JWT token  │ │ - Get users      │  │   │
        │  │  │              │ │ - Join with data │  │   │
        │  │  └──────────────┘ └──────────────────┘  │   │
        │  │  ┌──────────────────────────────────┐   │   │
        │  │  │ Teacher Controller                │   │   │
        │  │  │ - Get all teachers                │   │   │
        │  │  │ - Get single teacher              │   │   │
        │  │  └──────────────────────────────────┘   │   │
        │  └────────────────────┬────────────────────┘   │
        │                       ↓                        │
        │  ┌──────────────────────────────────────────┐ │
        │  │        Models                             │ │
        │  │  ┌──────────────┐ ┌────────────────────┐ │ │
        │  │  │ AuthUser     │ │ Teacher Model      │ │ │
        │  │  │ Model        │ │                    │ │ │
        │  │  │ - Validate   │ │ - Validate         │ │ │
        │  │  │ - Hash pswd  │ │ - Join with user   │ │ │
        │  │  │ - Save data  │ │ - Fetch data       │ │ │
        │  │  └──────────────┘ └────────────────────┘ │ │
        │  └────────────────────┬────────────────────┘ │
        │                       ↓                      │
        │  ┌──────────────────────────────────────────┐ │
        │  │        Database Query Builder             │ │
        │  │   (Prevents SQL injection)                │ │
        │  └────────────────────┬────────────────────┘ │
        └───────────────────────┼──────────────────────┘
                                ↓
           ┌────────────────────────────────────┐
           │    MySQL Database (Port 3306)      │
           │                                    │
           │  ┌──────────────────────────────┐ │
           │  │  auth_user Table             │ │
           │  │  ┌────────────────────────┐ │ │
           │  │  │ id (PK)                │ │ │
           │  │  │ email (UNIQUE)         │ │ │
           │  │  │ first_name             │ │ │
           │  │  │ last_name              │ │ │
           │  │  │ password (hashed)      │ │ │
           │  │  │ created_at             │ │ │
           │  │  │ updated_at             │ │ │
           │  │  └────────────────────────┘ │ │
           │  └──────────────────────────────┘ │
           │                │                  │
           │                │ 1-1 Relation     │
           │                ↓                  │
           │  ┌──────────────────────────────┐ │
           │  │  teachers Table              │ │
           │  │  ┌────────────────────────┐ │ │
           │  │  │ id (PK)                │ │ │
           │  │  │ user_id (FK, UNIQUE)   │ │ │
           │  │  │ university_name        │ │ │
           │  │  │ gender                 │ │ │
           │  │  │ year_joined            │ │ │
           │  │  │ created_at             │ │ │
           │  │  │ updated_at             │ │ │
           │  │  └────────────────────────┘ │ │
           │  └──────────────────────────────┘ │
           └────────────────────────────────────┘
```

---

## 🔄 Authentication Flow

```
┌─────────────┐
│   User      │
└──────┬──────┘
       │
       │ 1. Clicks "Register"
       ▼
┌────────────────────────────────────┐
│ Register Form Displayed            │
│ (React Page)                       │
│ - Email input                      │
│ - Password input                   │
│ - Name inputs                      │
│ - Teacher info inputs              │
└──────┬─────────────────────────────┘
       │
       │ 2. User fills form & submits
       ▼
┌────────────────────────────────────┐
│ Frontend Validation                │
│ - Email format check               │
│ - Required fields check            │
│ - Password strength check          │
└──────┬─────────────────────────────┘
       │
       │ 3. POST /api/users/create
       ▼
┌────────────────────────────────────┐
│ Backend Receives Request           │
│ - Parse form data                  │
│ - Validate inputs again            │
└──────┬─────────────────────────────┘
       │
       │ 4. Process Registration
       ▼
┌────────────────────────────────────┐
│ Create Transaction                 │
│ - Hash password with bcrypt        │
│ - Insert into auth_user            │
│ - Get inserted user ID             │
│ - Insert into teachers             │
│ - Link via user_id                 │
│ - Commit transaction               │
└──────┬─────────────────────────────┘
       │ Success?
       │ ├─ Yes → Return user_id (201)
       │ └─ No  → Return error (400)
       ↓
┌────────────────────────────────────┐
│ Frontend Receives Response         │
│ - Check status code                │
│ - Show success/error message       │
└──────┬─────────────────────────────┘
       │
       │ 5. Redirect to Login
       ▼
┌────────────────────────────────────┐
│ Login Page Displayed               │
│ - Email input                      │
│ - Password input                   │
└──────┬─────────────────────────────┘
       │
       │ 6. User logs in
       ▼
┌────────────────────────────────────┐
│ POST /api/auth/login               │
│ - Find user by email               │
│ - Compare password (bcrypt)        │
└──────┬─────────────────────────────┘
       │ Valid?
       │ ├─ Yes → Generate JWT token
       │ └─ No  → Return 401 error
       ▼
┌────────────────────────────────────┐
│ JWT Token Generated                │
│ Header: {typ: JWT, alg: HS256}     │
│ Payload: {id, email, name, exp}    │
│ Signature: HMACSHA256              │
└──────┬─────────────────────────────┘
       │
       │ 7. Token sent to frontend
       ▼
┌────────────────────────────────────┐
│ Frontend Stores Token              │
│ localStorage.setItem('token', JWT) │
│ localStorage.setItem('user', data) │
└──────┬─────────────────────────────┘
       │
       │ 8. Redirect to Dashboard
       ▼
┌────────────────────────────────────┐
│ Protected Dashboard Loads          │
│ GET /api/users/all                 │
│ GET /api/teachers/all              │
│                                    │
│ Authorization: Bearer {JWT token}  │
└──────┬─────────────────────────────┘
       │
       │ 9. Backend validates token
       ▼
┌────────────────────────────────────┐
│ Auth Filter                        │
│ - Decode JWT                       │
│ - Check expiration                 │
│ - Extract user data                │
│                                    │
│ Valid? → Continue                  │
│ Invalid? → Return 401              │
└──────┬─────────────────────────────┘
       │
       │ 10. Process request
       ▼
┌────────────────────────────────────┐
│ User/Teacher Controller            │
│ - Query database                   │
│ - Join tables if needed            │
│ - Return JSON data                 │
└──────┬─────────────────────────────┘
       │
       │ 11. Frontend receives data
       ▼
┌────────────────────────────────────┐
│ Display Tables                     │
│ - Users table                      │
│ - Teachers table                   │
│ - Logout button                    │
└──────┬─────────────────────────────┘
       │
       │ 12. User clicks logout
       ▼
┌────────────────────────────────────┐
│ Clear Token                        │
│ localStorage.removeItem('token')   │
│ localStorage.removeItem('user')    │
│ Redirect to login                  │
└────────────────────────────────────┘
```

---

## 📊 Data Flow Diagram

```
User Input (Form)
       ↓
   Frontend
       ↓
   Validation
       ↓
   API Request
   (with token)
       ↓
   Backend
       ↓
   CORS Filter
       ↓
   Route Dispatcher
       ↓
   Auth Filter
   (validate token)
       ↓
   Controller
       ↓
   Model
       ↓
   Database
   (MySQL)
       ↓
   Query Result
       ↓
   Response JSON
       ↓
   Frontend
       ↓
   Parse Data
       ↓
   Render UI
       ↓
   Display to User
```

---

## 🎨 Frontend Component Hierarchy

```
App (Router)
├── Home Page
│   ├── Welcome Message
│   └── Navigation Buttons
│
├── Register Page
│   ├── Form Component
│   │   ├── Email Input
│   │   ├── Name Inputs
│   │   ├── Password Input
│   │   ├── Teacher Info Inputs
│   │   └── Submit Button
│   └── Error Display
│
├── Login Page
│   ├── Form Component
│   │   ├── Email Input
│   │   ├── Password Input
│   │   └── Submit Button
│   └── Error Display
│
└── Dashboard (Protected)
    ├── Header
    │   ├── Welcome Message
    │   └── Logout Button
    ├── Tabs
    │   ├── Users Tab
    │   │   └── Users Table
    │   │       ├── Headers
    │   │       └── Data Rows
    │   └── Teachers Tab
    │       └── Teachers Table
    │           ├── Headers
    │           └── Data Rows
    └── Loading/Error States
```

---

## 🔌 API Endpoints Overview

```
Authentication Endpoints
├── POST /api/auth/register
│   ├── Body: email, name, password, teacher info
│   ├── Response: user_id (201) or error (400)
│   └── Auth: None
│
└── POST /api/auth/login
    ├── Body: email, password
    ├── Response: token, user data (200) or error (401)
    └── Auth: None

User Endpoints
├── POST /api/users/create
│   ├── Body: email, name, password, teacher info
│   ├── Response: user_id, teacher_id (201)
│   ├── Auth: None
│   └── Note: Creates user + teacher in transaction
│
├── GET /api/users/all
│   ├── Response: Array of users (200)
│   └── Auth: JWT token required
│
└── GET /api/users/{id}
    ├── Response: User with teacher data (200)
    ├── Auth: JWT token required
    └── Note: Joins with teacher table

Teacher Endpoints
├── GET /api/teachers/all
│   ├── Response: Array of teachers (200)
│   ├── Auth: JWT token required
│   └── Note: Includes user info via join
│
└── GET /api/teachers/{id}
    ├── Response: Teacher detail (200)
    ├── Auth: JWT token required
    └── Note: Includes user info via join
```

---

## 🗃️ Database Schema Overview

```
auth_user (Users Table)
┌──────────────────────────────────────┐
│ id: INT PRIMARY KEY AUTO_INCREMENT   │
│ email: VARCHAR(255) UNIQUE           │
│ first_name: VARCHAR(100)             │
│ last_name: VARCHAR(100)              │
│ password: VARCHAR(255)               │
│ created_at: DATETIME                 │
│ updated_at: DATETIME                 │
└──────────────────────────────────────┘
         │
         │ 1-1 Relationship
         │ user_id is FK
         ↓
teachers (Teachers Table)
┌──────────────────────────────────────┐
│ id: INT PRIMARY KEY AUTO_INCREMENT   │
│ user_id: INT UNIQUE NOT NULL         │
│ university_name: VARCHAR(255)        │
│ gender: ENUM (Male/Female/Other)     │
│ year_joined: INT                     │
│ created_at: DATETIME                 │
│ updated_at: DATETIME                 │
│                                      │
│ FOREIGN KEY (user_id)                │
│ REFERENCES auth_user(id)             │
│ ON DELETE CASCADE                    │
└──────────────────────────────────────┘
```

---

## 🛡️ Security Flow

```
User Input
   ↓
Frontend Validation
   ├─ Valid format
   ├─ Required fields
   └─ Password strength
   ↓
API Request
   ├─ HTTPS (recommended for production)
   └─ Headers: Content-Type, Authorization
   ↓
Backend Validation
   ├─ Input sanitization
   ├─ Business logic validation
   └─ Database constraints
   ↓
Password Security (for auth endpoints)
   ├─ Hash with bcrypt (not stored plain)
   └─ Verify with password_verify()
   ↓
JWT Token (for protected endpoints)
   ├─ HS256 algorithm
   ├─ Secret key in .env
   ├─ 1-hour expiration
   └─ Signature verification
   ↓
Database Protection
   ├─ Query Builder (prevents SQL injection)
   ├─ Parameterized queries
   └─ Foreign key constraints
   ↓
Response
   ├─ CORS headers set
   ├─ No sensitive data exposed
   └─ Proper HTTP status codes
```

---

## ✨ Technology Stack Visualization

```
                    Frontend (React)
        ┌───────────────────────────────────┐
        │                                   │
        │  React 18                         │
        │  - Functional Components          │
        │  - React Hooks                    │
        │                                   │
        │  React Router v6                  │
        │  - Client-side routing            │
        │  - Protected routes               │
        │                                   │
        │  Axios                            │
        │  - HTTP client                    │
        │  - Interceptors                   │
        │                                   │
        │  CSS3                             │
        │  - Responsive design              │
        │  - Gradients & animations         │
        │                                   │
        └───────────────────────────────────┘
                        ↕
                   HTTP/REST
                        ↕
                  Backend (PHP)
        ┌───────────────────────────────────┐
        │                                   │
        │  CodeIgniter 4                    │
        │  - MVC Architecture               │
        │  - Query Builder                  │
        │  - Migrations                     │
        │                                   │
        │  PHP 7.4+ / 8.0+                  │
        │  - Language                       │
        │  - Security functions             │
        │                                   │
        │  MySQL 5.7+                       │
        │  - Relational database            │
        │  - Transactions                   │
        │  - Indexes                        │
        │                                   │
        │  JWT Library                      │
        │  - Token generation               │
        │  - Token validation               │
        │                                   │
        │  Bcrypt                           │
        │  - Password hashing               │
        │  - Verification                   │
        │                                   │
        └───────────────────────────────────┘
```

---

## 📈 Project Structure Overview

```
intern assignment/
│
├── 📁 backend/
│   ├── 🔧 Configuration Files (5)
│   ├── 🎮 Controllers (5)
│   ├── 📊 Models (2)
│   ├── 🔒 Libraries & Filters (3)
│   ├── 🗄️ Migrations (2)
│   └── 📄 .env, composer.json
│
├── 📁 frontend/
│   ├── 📄 package.json
│   ├── 📁 src/
│   │   ├── 🌐 api/ (HTTP client)
│   │   ├── 📄 pages/ (4 pages)
│   │   ├── 🎨 components/ (1)
│   │   ├── 🎨 styles/ (4 CSS files)
│   │   └── 📄 App.js, index.js
│   └── 📁 public/ (HTML template)
│
├── 📚 Documentation (9 files)
├── 🛠️ Setup Scripts (2)
└── 📋 Additional Guides

Total: 36+ files, 2500+ lines of code, 1500+ lines of docs
```

---

This visual overview shows how all components connect and communicate!
