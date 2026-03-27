#!/bin/bash
# Run this script to set up and start the entire application

echo "======================================"
echo "Full Stack Application Setup"
echo "======================================"
echo ""

# Check if running on Windows
if [[ "$OSTYPE" == "msys" || "$OSTYPE" == "win32" ]]; then
    echo "Detected Windows environment"
    echo ""
    echo "BACKEND SETUP:"
    echo "1. Open PowerShell"
    echo "2. Navigate to backend folder: cd backend"
    echo "3. Run: composer install"
    echo "4. Create database: mysql -u root -p"
    echo "   Then: CREATE DATABASE fullstack_db;"
    echo "5. Run migrations: php spark migrate"
    echo "6. Start server: php spark serve"
    echo ""
    echo "FRONTEND SETUP (in new PowerShell):"
    echo "1. Navigate to frontend folder: cd frontend"
    echo "2. Run: npm install"
    echo "3. Start: npm start"
    echo ""
else
    echo "Detected Unix/Linux/Mac environment"
    echo ""
    
    # Backend setup
    echo "Setting up backend..."
    cd backend
    
    if [ ! -d "vendor" ]; then
        echo "Installing backend dependencies..."
        composer install
    fi
    
    cd ..
    
    # Frontend setup
    echo "Setting up frontend..."
    cd frontend
    
    if [ ! -d "node_modules" ]; then
        echo "Installing frontend dependencies..."
        npm install
    fi
    
    cd ..
    
    echo ""
    echo "======================================"
    echo "Setup complete!"
    echo "======================================"
    echo ""
    echo "To start the application:"
    echo "1. Backend: cd backend && php spark serve"
    echo "2. Frontend: cd frontend && npm start"
    echo ""
fi
