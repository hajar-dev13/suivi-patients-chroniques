// src/components/MesureList.js
import React, { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import api, { getErreur } from '../api';
import { TYPES_MESURE, formatDate } from '../constants';

// Patient : ses propres mesures (CRUD) — Médecin : historique d'un patient (/patients/:id/mesures)
function MesureList() {
  const { id } = useParams();
  const estMedecin = Boolean(id);
  const [mesures, setMesures] = useState([]);
  const [patient, setPatient] = useState(null);
  const [type, setType] = useState('');
  const [version, setVersion] = useState(0);
  const [erreur, setErreur] = useState('');

  useEffect(() => {
    api.get('/mesures', { params: { patient_id: id, type_mesure: type } })
      .then(res => setMesures(res.data))
      .catch(e => setErreur(getErreur(e)));
  }, [id, type, version]);

  useEffect(() => {
    if (id) api.get(`/patients/${id}`).then(res => setPatient(res.data)).catch(() => {});
  }, [id]);

  const deleteMesure = mid => {
    if (!window.confirm('Supprimer cette mesure ?')) return;
    api.delete(`/mesures/${mid}`).then(() => setVersion(v => v + 1)).catch(e => setErreur(getErreur(e)));
  };

  return (
    <div className="liste">
      <h2>{estMedecin ? `Mesures de ${patient ? `${patient.prenom} ${patient.nom}` : '…'}` : 'Mes mesures'} ({mesures.length})</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      {estMedecin
        ? <Link className="btn btn-secondary" to="/patients">← Retour aux patients</Link>
        : <Link className="btn btn-primary" to="/mesures/ajouter">Saisir une mesure</Link>}
      <div className="filtres">
        <select value={type} onChange={e => setType(e.target.value)}>
          <option value="">Tous les types</option>
          {Object.keys(TYPES_MESURE).map(t => <option key={t}>{t}</option>)}
        </select>
      </div>

      {mesures.length === 0 ? (
        <div className="aucun"><p>Aucune mesure enregistrée</p></div>
      ) : (
        <table className="tableau">
          <thead>
            <tr><th>Date</th><th>Type</th><th>Valeur</th><th>Commentaire</th><th>État</th>{!estMedecin && <th>Actions</th>}</tr>
          </thead>
          <tbody>
            {mesures.map(m => (
              <tr key={m.id} className={m.est_anormale ? 'ligne-alerte' : ''}>
                <td>{formatDate(m.date_mesure)}</td>
                <td>{m.type_mesure}</td>
                <td>{m.valeur} {m.unite}</td>
                <td>{m.commentaire}</td>
                <td><span className={`badge ${m.est_anormale ? 'statut-alerte' : 'statut-ok'}`}>{m.est_anormale ? 'Anormale' : 'Normale'}</span></td>
                {!estMedecin && (
                  <td>
                    <Link className="btn btn-secondary" to={`/mesures/modifier/${m.id}`}>Modifier</Link>
                    <button className="btn btn-danger" onClick={() => deleteMesure(m.id)}>Supprimer</button>
                  </td>
                )}
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
}

export default MesureList;
