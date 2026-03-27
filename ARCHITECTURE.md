# Full Stack Application - Complete Code Repository

## 📁 Project Structure

```
intern assignment/
├── backend/                          # CodeIgniter 4 REST API
│   ├── app/
│   │   ├── Config/
│   │   │   ├── Database.php          # Database connection config
│   │   │   ├── Routes.php            # API route definitions
│   │   │   ├── Filters.php           # Filter configuration
│   │   │   ├── Validation.php        # Validation rules
│   │   │   └── Exceptions.php        # Exception handling
│   │   ├── Controllers/
│   │   │   ├── AuthController.php    # Register & Login logic
│   │   │   ├── UserController.php    # User CRUD & queries
│   │   │   ├── TeacherController.php # Teacher data retrieval
│   │   │   └── Home.php              # API info endpoint
│   │   ├── Models/
│   │   │   ├── AuthUserModel.php     # User database model
│   │   │   └── TeacherModel.php      # Teacher database model
│   │   ├── Database/
│   │   │   └── Migrations/
│   │   │       ├── 2024-01-01-000001_CreateAuthUserTable.php
│   │   │       └── 2024-01-01-000002_CreateTeachersTable.php
│   │   ├── Libraries/
│   │   │   └── JWT.php               # JWT token generation & validation
│   │   └── Filters/
│   │       ├── AuthFilter.php        # JWT authentication middleware
│   │       └── CORSFilter.php        # CORS headers support
│   ├── .env                          # Environment variables
│   ├── composer.json                 # PHP dependencies
│   └── spark                         # CLI tool entry point
│
└── frontend/                         # React 18 Application
    ├── src/
    │   ├── api/
    │   │   └── apiClient.js          # Axios API client with interceptors
    │   ├── pages/
    │   │   ├── Home.js               # Landing page
    │   │   ├── Register.js           # User registration form
    │   │   ├── Login.js              # User login form
    │   │   └── Dashboard.js          # Protected dashboard with data tables
    │   ├── components/
    │   │   └── PrivateRoute.js       # Route protection wrapper
    │   ├── styles/
    │   │   ├── Home.css              # Home page styling
    │   │   ├── Auth.css              # Login/Register form styling
    │   │   ├── Dashboard.css         # Dashboard styling
    │   │   └── App.css               # Global styling
    │   ├── App.js                    # Main App component with routing
    │   └── index.js                  # React entry point
    ├── public/
    │   └── index.html                # HTML template
    └── package.json                  # NPM dependencies

├── README.md                         # Complete documentation
├── QUICKSTART.md                     # Quick setup guide
├── DATABASE.sql                      # Database schema SQL
├── POSTMAN_TESTING.md               # API testing guide
└── ARCHITECTURE.md                   # This file - detailed architecture

```

## 🔑 Key Features

### Backend Features (CodeIgniter 4)
- ✅ RESTful API architecture
- ✅ JWT Token-based authentication
- ✅ Bcrypt password hashing
- ✅ Database migrations
- ✅ CORS support
- ✅ Input validation
- ✅ Transaction support (Atomic operations)
- ✅ Error handling

### Frontend Features (React 18)
- ✅ React Router v6 for routing
- ✅ Axios with interceptors
- ✅ Protected routes
- ✅ LocalStorage token management
- ✅ Form validation
- ✅ Data table components
- ✅ Responsive design
- ✅ Loading states

## 📊 Database Schema

### auth_user Table (1 side of 1-1 relationship)
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| email | VARCHAR(255) | UNIQUE NOT NULL |
| first_name | VARCHAR(100) | NOT NULL |
| last_name | VARCHAR(100) | NOT NULL |
| password | VARCHAR(255) | NOT NULL |
| created_at | DATETIME | DEFAULT CURRENT_TIMESTAMP |
| updated_at | DATETIME | DEFAULT CURRENT_TIMESTAMP |

### teachers Table (1 side of 1-1 relationship)
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| user_id | INT | UNIQUE NOT NULL, FK → auth_user |
| university_name | VARCHAR(255) | NOT NULL |
| gender | ENUM | ('Male', 'Female', 'Other') |
| year_joined | INT | NOT NULL |
| created_at | DATETIME | DEFAULT CURRENT_TIMESTAMP |
| updated_at | DATETIME | DEFAULT CURRENT_TIMESTAMP |

## 🔐 Authentication Flow

```
┌─────────────┐
│   User      │
└──────┬──────┘
       │
       │ 1. Register
       ▼
┌──────────────────────┐
│ /api/auth/register   │
│ POST                 │
│ - Validate input     │
│ - Hash password      │
│ - Create auth_user   │
│ - Create teacher     │
└──────┬───────────────┘
       │
       │ 2. Login
       ▼
┌──────────────────────┐
│ /api/auth/login      │
│ POST                 │
│ - Verify credentials │
│ - Generate JWT token │
└──────┬───────────────┘
       │
       │ Returns token
       ▼
┌──────────────────────┐
│ Frontend             │
│ Store token in       │
│ localStorage         │
└──────┬───────────────┘
       │
       │ 3. API Request with token
       ▼
┌──────────────────────┐
│ /api/users/all       │
│ GET                  │
│ Header:              │
│ Authorization:       │
│ Bearer {token}       │
└──────┬───────────────┘
       │
       │ 4. Verify token
       ▼
┌──────────────────────┐
│ AuthFilter           │
│ - Decode JWT         │
│ - Check expiration   │
│ - Extract user data  │
└──────┬───────────────┘
       │
       │ If valid
       ▼
┌──────────────────────┐
│ Protected Endpoint   │
│ Process request      │
│ Return data          │
└──────────────────────┘
```

## 🛣️ API Routes

### Authentication Routes
```
POST   /api/auth/register      → AuthController::register()
POST   /api/auth/login         → AuthController::login()
```

### User Routes
```
POST   /api/users/create       → UserController::create()
GET    /api/users/all          → UserController::getAllUsers()
GET    /api/users/{id}         → UserController::getUser()
```

### Teacher Routes
```
GET    /api/teachers/all       → TeacherController::getAllTeachers()
GET    /api/teachers/{id}      → TeacherController::getTeacher()
```

## 🔄 Complete Request/Response Examples

### Register Flow
**Request:**
```http
POST /api/auth/register
Content-Type: application/x-www-form-urlencoded

email=john@example.com
first_name=John
last_name=Doe
password=password123
university_name=MIT
gender=Male
year_joined=2020
```

**Response (201):**
```json
{
  "message": "User registered successfully",
  "user_id": 1
}
```

### Login Flow
**Request:**
```http
POST /api/auth/login
Content-Type: application/x-www-form-urlencoded

email=john@example.com
password=password123
```

**Response (200):**
```json
{
  "message": "Login successful",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "user": {
    "id": 1,
    "email": "john@example.com",
    "first_name": "John",
    "last_name": "Doe"
  }
}
```

### Protected API Request
**Request:**
```http
GET /api/users/all
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

**Response (200):**
```json
{
  "message": "Users retrieved successfully",
  "data": [
    {
      "id": 1,
      "email": "john@example.com",
      "first_name": "John",
      "last_name": "Doe",
      "created_at": "2024-01-15 10:30:00"
    }
  ]
}
```

## 🧪 Testing

### API Testing (Postman)
1. See POSTMAN_TESTING.md for complete test cases
2. Test all endpoints with sample data
3. Test error scenarios (invalid login, missing token, etc.)

### Frontend Testing
1. Register a new account
2. Login with credentials
3. Navigate to dashboard
4. Verify users and teachers data displays
5. Test logout functionality

## 🚀 Deployment Checklist

- [ ] Change CI_ENVIRONMENT to 'production'
- [ ] Set strong JWT_SECRET_KEY
- [ ] Configure database with strong credentials
- [ ] Enable HTTPS
- [ ] Restrict CORS origins
- [ ] Run database migrations
- [ ] Build React for production (npm run build)
- [ ] Deploy backend to server
- [ ] Deploy frontend to CDN or server
- [ ] Set up environment variables on production
- [ ] Test all APIs on production server
- [ ] Monitor logs and errors

## 📝 Code Quality

### Backend (PHP/CodeIgniter)
- Object-oriented design with Models, Controllers
- Input validation and error handling
- SQL injection prevention via Query Builder
- Password security with bcrypt hashing
- JWT token security with HS256 algorithm
- Proper HTTP status codes

### Frontend (React)
- Component-based architecture
- Proper state management
- Protected route implementation
- Axios interceptors for token management
- Responsive CSS with gradients
- Error boundary patterns

## 🔗 Technology Stack

**Backend:**
- PHP 7.4+ / 8.0+
- CodeIgniter 4.4
- MySQL 5.7+
- JWT (Firebase JWT library)

**Frontend:**
- React 18
- React Router v6
- Axios
- CSS3

**Tools:**
- Composer (PHP dependency manager)
- npm (Node package manager)
- Git (version control)

## 📚 Additional Resources

- [CodeIgniter 4 Documentation](https://codeigniter.com/user_guide/)
- [React Documentation](https://react.dev/)
- [JWT Introduction](https://jwt.io/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
