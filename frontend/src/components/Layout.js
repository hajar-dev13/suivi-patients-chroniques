
// src/components/Layout.js
import React, { useEffect, useState } from 'react';
import { NavLink, Outlet, useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { ROLES } from '../constants';
import api from '../api';

const MENUS = {
  PATIENT: [
    ['/', 'Tableau de bord'],
    ['/mesures', 'Mes mesures'],
    ['/traitements', 'Mes traitements'],
    ['/consultations', 'Consultations'],
    ['/notifications', 'Notifications']
  ],

   MEDECIN: [
    ['/', 'Tableau de bord'],
    ['/patients', 'Patients'],
    ['/traitements', 'Traitements'],
    ['/consultations', 'Consultations'],
    ['/notifications', 'Notifications'],
    ['/compte', 'Mon compte']
  ],

  ADMIN: [
    ['/', 'Statistiques'],
    ['/medecins', 'Médecins'],
    ['/transferts', 'Transferts']
  ]
};

function Layout() {
  const { user, logout } = useAuth();
  const navigate = useNavigate();
  const location = useLocation();
  const [nonLues, setNonLues] = useState(0);

  // Nombre de notifications non lues
    useEffect(() => {
    const charger = () => api.get('/notifications')
      .then(res => setNonLues(res.data.filter(n => !n.lue).length))
      .catch(() => {});

    charger();
    const minuterie = setInterval(charger, 30000);
    window.addEventListener('notifications-maj', charger);

    return () => {
      clearInterval(minuterie);
      window.removeEventListener('notifications-maj', charger);
    };
  }, [location.pathname]);

  const deconnexion = () => logout().then(() => navigate('/login'));

  return (
    <div className="app">
      <header className="app-header">

        <p>{user.prenom} {user.nom} — {ROLES[user.role]}</p>
        <button className="btn btn-secondary" onClick={deconnexion}>
          Se déconnecter
        </button>
      </header>

      <nav className="menu">
        {MENUS[user.role].map(([chemin, libelle]) => (
          <NavLink
            key={chemin}
            to={chemin}
            end={chemin === '/'}
            className={({ isActive }) => `onglet ${isActive ? 'actif' : ''}`}
          >
            {libelle}
            {chemin === '/notifications' && nonLues > 0 &&
              <span className="pastille">{nonLues}</span>}
          </NavLink>
        ))}
      </nav>

      <main className="app-container">
        <Outlet />
      </main>
    </div>
  );
}

export default Layout;
