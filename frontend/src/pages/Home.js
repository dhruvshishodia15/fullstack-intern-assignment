import React from 'react';
import { useNavigate } from 'react-router-dom';
import '../styles/Home.css';

function Home() {
  const navigate = useNavigate();
  const token = localStorage.getItem('token');

  return (
    <div className="home-container">
      <div className="home-content">
        <h1>Welcome to Full Stack Application</h1>
        <p>A complete authentication and user management system with React and CodeIgniter</p>
        
        <div className="button-group">
          {token ? (
            <>
              <button onClick={() => navigate('/dashboard')} className="btn btn-primary">
                Go to Dashboard
              </button>
            </>
          ) : (
            <>
              <button onClick={() => navigate('/login')} className="btn btn-primary">
                Login
              </button>
              <button onClick={() => navigate('/register')} className="btn btn-secondary">
                Register
              </button>
            </>
          )}
        </div>
      </div>
    </div>
  );
}

export default Home;
