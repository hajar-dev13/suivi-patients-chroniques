// src/components/Dashboard.js
import React, { useEffect, useState } from 'react';
import { useAuth } from '../context/AuthContext';
import api, { getErreur } from '../api';

const LABELS = {
  patients: 'Patients', medecins: 'Médecins', mesures: 'Mesures', anomalies: 'Mesures anormales',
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

  // Les indicateurs simples sont des nombres ; la liste « par médecin » (administrateur) est affichée à part
  const { par_medecin: parMedecin, ...indicateurs } = stats || {};

  return (
    <div className="statistiques">
      <h2>Tableau de bord</h2>
      {erreur && <div className="error-message">{erreur}</div>}

      {stats && (
        <div className="stats-grid">
          {Object.entries(indicateurs).map(([cle, valeur]) => (
            <div key={cle} className={`stat-item ${CLASSES[cle] || ''}`}>
              <div className="stat-valeur">{valeur}</div>
              <div className="stat-label">{LABELS[cle] || cle}</div>
            </div>
          ))}
        </div>
      )}

      {user.role === 'ADMIN' && parMedecin && (
        <>
          <h3>Patients par médecin</h3>
          {parMedecin.length === 0 ? (
            <div className="aucun"><p>Aucun médecin enregistré</p></div>
          ) : (
            <div className="grille">
              {parMedecin.map(m => (
                <div key={m.id} className="carte">
                  <div className="carte-header">
                    <h3>Dr {m.prenom} {m.nom}</h3>
                    <span className="badge statut-ok">{m.nb_patients} patient{m.nb_patients > 1 ? 's' : ''}</span>
                  </div>
                  <div className="carte-details">
                    <div className="detail"><span className="label">Spécialité :</span><span className="valeur">{m.specialite}</span></div>
                  </div>
                  {m.patients.length === 0 ? (
                    <p className="sous-titre">Aucun patient</p>
                  ) : (
                    <div className="badges">
                      {m.patients.map(p => <span key={p.id} className="badge statut-neutre">{p.prenom} {p.nom}</span>)}
                    </div>
                  )}
                </div>
              ))}
            </div>
          )}
        </>
      )}

      {user.role === 'MEDECIN' && (
        <div className="export-actions">
          <button className="btn btn-secondary" onClick={() => exporter('patients', 'excel')}>Mes patients (Excel)</button>
          <button className="btn btn-secondary" onClick={() => exporter('mesures', 'excel')}>Mesures (Excel)</button>
          <button className="btn btn-primary" onClick={() => exporter('statistiques', 'pdf')}>Statistiques (PDF)</button>
        </div>
      )}

      {user.role === 'ADMIN' && (
        <div className="export-actions">
          <button className="btn btn-secondary" onClick={() => exporter('statistiques', 'excel')}>Statistiques (Excel)</button>
          <button className="btn btn-primary" onClick={() => exporter('statistiques', 'pdf')}>Statistiques (PDF)</button>
        </div>
      )}
    </div>
  );
}

export default Dashboard;