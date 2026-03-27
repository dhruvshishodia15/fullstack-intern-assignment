## Quick Start Guide

### Prerequisites
- PHP 7.4+ with MySQL extension
- MySQL 5.7+ server
- Node.js 14+ with npm
- Composer (PHP package manager)
- Git (optional)

### Installation Steps

#### Step 1: Setup Backend

1. Open PowerShell/Command Prompt
2. Navigate to backend folder:
   ```
   cd "c:\Users\Dhruv Rana\OneDrive\Desktop\intern assignment\backend"
   ```

3. Install dependencies:
   ```
   composer install
   ```

4. Create MySQL database:
   ```
   mysql -u root -p
   > CREATE DATABASE fullstack_db;
   > EXIT;
   ```

5. Run migrations:
   ```
   php spark migrate
   ```

6. Start backend server:
   ```
   php spark serve
   ```
   
   Backend running at: http://localhost:8000

#### Step 2: Setup Frontend

1. Open new PowerShell/Command Prompt tab
2. Navigate to frontend folder:
   ```
   cd "c:\Users\Dhruv Rana\OneDrive\Desktop\intern assignment\frontend"
   ```

3. Install dependencies:
   ```
   npm install
   ```

4. Start frontend:
   ```
   npm start
   ```
   
   Frontend running at: http://localhost:3000

### Usage

1. Open browser to http://localhost:3000
2. Click "Register" to create new account
3. Fill in all fields including teacher information
4. Login with your credentials
5. View Users and Teachers in Dashboard

### First Test Account

Email: test@example.com
Password: password123

(Create this by running the registration form or importing the SQL file)

### Stop Servers

- Backend: Press Ctrl+C in backend terminal
- Frontend: Press Ctrl+C in frontend terminal
