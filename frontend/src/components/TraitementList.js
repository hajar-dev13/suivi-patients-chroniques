// src/components/TraitementList.js
import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import api, { getErreur } from '../api';
import { useAuth } from '../context/AuthContext';
import { versInputDate } from '../constants';

function TraitementList() {
  const { user } = useAuth();
  const estMedecin = user.role === 'MEDECIN';
  const [traitements, setTraitements] = useState([]);
  const [version, setVersion] = useState(0);
  const [erreur, setErreur] = useState('');
  const [info, setInfo] = useState('');

  useEffect(() => {
    api.get('/traitements').then(res => setTraitements(res.data)).catch(e => setErreur(getErreur(e)));
  }, [version]);

  const recharger = () => setVersion(v => v + 1);
  const terminer = id => api.post(`/traitements/${id}/terminer`).then(recharger).catch(e => setErreur(getErreur(e)));
  const supprimer = id => {
    if (!window.confirm('Supprimer ce traitement et ses rappels ?')) return;
    api.delete(`/traitements/${id}`).then(recharger).catch(e => setErreur(getErreur(e)));
  };
  // Un rappel déclenche une notification pour le patient
  const testerRappel = idRappel => {
    api.post(`/rappels/${idRappel}/declencher`)
      .then(() => { setInfo('Rappel envoyé : une notification a été créée.'); window.dispatchEvent(new Event('notifications-maj')); })
      .catch(e => setErreur(getErreur(e)));
  };

  return (
    <div className="liste">
      <h2>{estMedecin ? 'Traitements prescrits' : 'Mes traitements'} ({traitements.length})</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      {info && <div className="info-message">{info}</div>}
      {estMedecin && <Link className="btn btn-primary" to="/traitements/ajouter">Prescrire un traitement</Link>}

      {traitements.length === 0 ? (
        <div className="aucun"><p>Aucun traitement</p></div>
      ) : (
        <div className="grille">
          {traitements.map(t => (
            <div key={t.id} className="carte">
              <div className="carte-header">
                <h3>{t.medicament}</h3>
                <span className={`badge ${t.est_actif ? 'statut-ok' : 'statut-neutre'}`}>{t.est_actif ? 'Actif' : t.statut}</span>
              </div>
              <div className="carte-details">
                {estMedecin && t.patient && <div className="detail"><span className="label">Patient :</span><span className="valeur">{t.patient.prenom} {t.patient.nom}</span></div>}
                <div className="detail"><span className="label">Posologie :</span><span className="valeur">{t.posologie}</span></div>
                <div className="detail"><span className="label">Période :</span><span className="valeur">{versInputDate(t.date_debut)} → {versInputDate(t.date_fin)}</span></div>
                {(t.rappels || []).map(r => (
                  <div key={r.id} className="detail">
                    <span className="label">Rappel {r.frequence.toLowerCase()} :</span>
                    <span className="valeur">{r.actif ? String(r.date_heure).slice(11, 16) : 'désactivé'}</span>
                  </div>
                ))}
              </div>
              <div className="carte-actions">
                {(t.rappels || []).filter(r => r.actif).map(r => (
                  <button key={r.id} className="btn btn-warning" onClick={() => testerRappel(r.id)}>Tester le rappel</button>
                ))}
                {estMedecin && t.statut === 'En cours' && <button className="btn btn-success" onClick={() => terminer(t.id)}>Terminer</button>}
                {estMedecin && <Link className="btn btn-secondary" to={`/traitements/modifier/${t.id}`}>Modifier</Link>}
                {estMedecin && <button className="btn btn-danger" onClick={() => supprimer(t.id)}>Supprimer</button>}
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

export default TraitementList;
