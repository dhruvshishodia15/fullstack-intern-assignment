import axios from 'axios';

const API_URL = 'http://localhost:8000/api';

const api = axios.create({
  baseURL: API_URL,
});

// Add token to requests
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

// Auth API Calls
export const authAPI = {
  register: (userData) => api.post('/auth/register', userData),
  login: (credentials) => api.post('/auth/login', credentials),
};

// Users API Calls
export const usersAPI = {
  createUserWithTeacher: (userData) => api.post('/users/create', userData),
  getAllUsers: () => api.get('/users/all'),
  getUser: (id) => api.get(`/users/${id}`),
};

// Teachers API Calls
export const teachersAPI = {
  getAllTeachers: () => api.get('/teachers/all'),
  getTeacher: (id) => api.get(`/teachers/${id}`),
};

export default api;
