// src/components/Dashboard.js
import React, { useEffect, useState } from 'react';
import { useAuth } from '../context/AuthContext';
import api, { getErreur } from '../api';

const LABELS = {
  patients: 'Patients', utilisateurs: 'Utilisateurs', mesures: 'Mesures', anomalies: 'Mesures anormales',
  traitements_actifs: 'Traitements actifs', consultations_a_venir: 'Consultations à venir',
  consultations_en_attente: 'Demandes en attente'
};
const CLASSES = { anomalies: 'alerte', traitements_actifs: 'ok', consultations_a_venir: 'info', consultations_en_attente: 'info' };

function Dashboard() {
  const { user } = useAuth();
  const [stats, setStats] = useState(null);
  const [erreur, setErreur] = useState('');

  useEffect(() => {
    api.get('/dashboard').then(res => setStats(res.data)).catch(e => setErreur(getErreur(e)));
  }, []);

  // Export PDF / Excel généré par Laravel
  const exporter = (type, format) => {
    api.get(`/export/${type}`, { params: { format }, responseType: 'blob' })
      .then(res => {
        const lien = document.createElement('a');
        lien.href = URL.createObjectURL(res.data);
        lien.download = `${type}.${format === 'pdf' ? 'pdf' : 'xlsx'}`;
        lien.click();
      })
      .catch(e => setErreur(getErreur(e)));
  };

  return (
    <div className="statistiques">
      <h2>Tableau de bord</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      {stats && (
        <div className="stats-grid">
          {Object.entries(stats).map(([cle, valeur]) => (
            <div key={cle} className={`stat-item ${CLASSES[cle] || ''}`}>
              <div className="stat-valeur">{valeur}</div>
              <div className="stat-label">{LABELS[cle] || cle}</div>
            </div>
          ))}
        </div>
      )}
      {user.role !== 'PATIENT' && (
        <div className="export-actions">
          <button className="btn btn-secondary" onClick={() => exporter('patients', 'excel')}>Patients (Excel)</button>
          <button className="btn btn-secondary" onClick={() => exporter('mesures', 'excel')}>Mesures (Excel)</button>
          <button className="btn btn-primary" onClick={() => exporter('statistiques', 'pdf')}>Statistiques (PDF)</button>
        </div>
      )}
    </div>
  );
}

export default Dashboard;
