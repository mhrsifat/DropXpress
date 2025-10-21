import axios from 'axios';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE || '',
  withCredentials: true,
  headers: { 'Content-Type': 'application/json' }
});

// interceptor example - log and rethrow
api.interceptors.response.use(
  r => r,
  err => {
    // could hook into a central toast or logger
    console.error('API error:', err);
    return Promise.reject(err);
  }
);

export default api;