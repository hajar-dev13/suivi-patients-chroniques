// src/components/Login.js
import React, { useState } from 'react';
import { useNavigate, Navigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { getErreur } from '../api';

function Login() {
  const { user, login } = useAuth();
  const navigate = useNavigate();
  const [form, setForm] = useState({ email: '', password: '' });
  const [erreur, setErreur] = useState('');

  if (user) return <Navigate to="/" replace />;

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    login(form.email, form.password)
      .then(() => navigate('/'))
      .catch(err => setErreur(getErreur(err)));
  };

  return (
    <div className="login-page">
      <header className="app-header">
        <h1>Suivi des Patients Chroniques</h1>
        <p>Mesures, traitements et consultations au même endroit</p>
      </header>
      <form className="formulaire login" onSubmit={handleSubmit}>
        <h2>Connexion</h2>
        {erreur && <div className="error-message">{erreur}</div>}
        <div className="form-group">
          <label>Email :</label>
          <input name="email" type="email" value={form.email} onChange={handleChange} required />
        </div>
        <div className="form-group">
          <label>Mot de passe :</label>
          <input name="password" type="password" value={form.password} onChange={handleChange} required />
        </div>
        <button type="submit" className="btn btn-primary">Se connecter</button>
      </form>
    </div>
  );
}

export default Login;
