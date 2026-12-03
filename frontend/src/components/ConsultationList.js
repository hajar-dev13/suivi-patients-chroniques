// src/components/ConsultationList.js
import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import api, { getErreur } from '../api';
import { useAuth } from '../context/AuthContext';
import { formatDate } from '../constants';

const CLASSES = { 'Demandée': 'statut-attente', 'Confirmée': 'statut-ok', 'Terminée': 'statut-neutre', 'Annulée': 'statut-alerte' };

function ConsultationList() {
  const { user } = useAuth();
  const estMedecin = user.role === 'MEDECIN';
  const [consultations, setConsultations] = useState([]);
  const [version, setVersion] = useState(0);
  const [erreur, setErreur] = useState('');

  useEffect(() => {
    api.get('/consultations').then(res => setConsultations(res.data)).catch(e => setErreur(getErreur(e)));
  }, [version]);

  // action = terminer | annuler
  const action = (id, nom) => {
    api.post(`/consultations/${id}/${nom}`).then(() => setVersion(v => v + 1)).catch(e => setErreur(getErreur(e)));
  };
  const supprimer = id => {
    if (!window.confirm('Supprimer cette consultation ?')) return;
    api.delete(`/consultations/${id}`).then(() => setVersion(v => v + 1)).catch(e => setErreur(getErreur(e)));
  };

  return (
    <div className="liste">
      <h2>Consultations ({consultations.length})</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <Link className="btn btn-primary" to="/consultations/ajouter">{estMedecin ? 'Planifier une consultation' : 'Demander une consultation'}</Link>

      {consultations.length === 0 ? (
        <div className="aucun"><p>Aucune consultation</p></div>
      ) : (
        <div className="grille">
          {consultations.map(c => (
            <div key={c.id} className="carte">
              <div className="carte-header">
                <h3>{c.type}</h3>
                <span className={`badge ${CLASSES[c.statut]}`}>{c.statut}</span>
              </div>
              <div className="carte-details">
                {estMedecin && c.patient && <div className="detail"><span className="label">Patient :</span><span className="valeur">{c.patient.prenom} {c.patient.nom}</span></div>}
                {!estMedecin && c.medecin && <div className="detail"><span className="label">Médecin :</span><span className="valeur">Dr {c.medecin.nom}</span></div>}
                <div className="detail"><span className="label">Date :</span><span className="valeur">{c.date_heure ? formatDate(c.date_heure) : 'À fixer'}</span></div>
                <div className="detail"><span className="label">Motif :</span><span className="valeur">{c.motif}</span></div>
                {c.type === 'Téléconsultation' && c.lien_visio && (
                  <div className="detail">
                    <span className="label">Lien du meet :</span>
                    <span className="valeur" style={{ wordBreak: 'break-all', userSelect: 'all' }}>{c.lien_visio}</span>
                  </div>
                )}
                {c.compte_rendu && <div className="detail"><span className="label">Compte rendu :</span><span className="valeur">{c.compte_rendu}</span></div>}
              </div>
              <div className="carte-actions">
                {estMedecin && c.statut === 'Demandée' && <Link className="btn btn-success" to={`/consultations/modifier/${c.id}`}>Fixer la date et confirmer</Link>}
                {estMedecin && c.statut === 'Confirmée' && <button className="btn btn-primary" onClick={() => action(c.id, 'terminer')}>Terminer</button>}
                {estMedecin && <Link className="btn btn-secondary" to={`/consultations/modifier/${c.id}`}>Modifier</Link>}
                {['Demandée', 'Confirmée'].includes(c.statut) && <button className="btn btn-warning" onClick={() => action(c.id, 'annuler')}>Annuler</button>}
                {estMedecin && <button className="btn btn-danger" onClick={() => supprimer(c.id)}>Supprimer</button>}
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

export default ConsultationList;