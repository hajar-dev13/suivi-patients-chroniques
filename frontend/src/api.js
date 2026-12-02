// src/api.js
import axios from 'axios';

const api = axios.create({
  baseURL: process.env.REACT_APP_API_URL || 'http://127.0.0.1:8000/api',
  headers: { Accept: 'application/json' }
});

// Ajoute le token (Laravel Sanctum) à chaque requête
api.interceptors.request.use(config => {
  const token = localStorage.getItem('token');
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

// Si le token est invalide : retour à la page de connexion
api.interceptors.response.use(
  res => res,
  err => {
    if (err.response && err.response.status === 401 && !window.location.pathname.startsWith('/login')) {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      window.location.href = '/login';
    }
    return Promise.reject(err);
  }
);

// Transforme une erreur Laravel (validation 422 ou autre) en texte
export const getErreur = (err) => {
  const data = err.response && err.response.data;
  if (data && data.errors) return Object.values(data.errors).flat().join(' ');
  return (data && data.message) || 'Impossible de contacter le serveur.';
};

export default api;
