// src/components/PatientList.js
import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import api, { getErreur } from '../api';

function PatientList() {
  const [patients, setPatients] = useState([]);
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 });
  const [search, setSearch] = useState('');
  const [sexe, setSexe] = useState('');
  const [page, setPage] = useState(1);
  const [version, setVersion] = useState(0);
  const [erreur, setErreur] = useState('');

  // Rechercher + filtrer + paginer (côté Laravel)
  useEffect(() => {
    api.get('/patients', { params: { search, sexe, page } })
      .then(res => { setPatients(res.data.data); setMeta(res.data); })
      .catch(e => setErreur(getErreur(e)));
  }, [search, sexe, page, version]);

  const deletePatient = id => {
    if (!window.confirm('Supprimer ce patient et toutes ses données ?')) return;
    api.delete(`/patients/${id}`).then(() => setVersion(v => v + 1)).catch(e => setErreur(getErreur(e)));
  };

  return (
    <div className="liste">
      <h2>Liste des patients ({meta.total})</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <Link className="btn btn-primary" to="/patients/ajouter">Ajouter un patient</Link>
      <div className="filtres">
        <input placeholder="Rechercher (nom, prénom, email)..." value={search}
          onChange={e => { setSearch(e.target.value); setPage(1); }} />
        <select value={sexe} onChange={e => { setSexe(e.target.value); setPage(1); }}>
          <option value="">Tous les sexes</option>
          <option>Homme</option>
          <option>Femme</option>
        </select>
      </div>

      {patients.length === 0 ? (
        <div className="aucun"><p>Aucun patient trouvé</p></div>
      ) : (
        <table className="tableau">
          <thead>
            <tr><th>Nom</th><th>Âge</th><th>Sexe</th><th>Email</th><th>Téléphone</th><th>Alertes</th><th>Actions</th></tr>
          </thead>
          <tbody>
            {patients.map(p => (
              <tr key={p.id}>
                <td>{p.prenom} {p.nom}</td>
                <td>{p.age} ans</td>
                <td>{p.sexe}</td>
                <td>{p.email}</td>
                <td>{p.telephone}</td>
                <td>{p.nb_anomalies > 0 ? <span className="badge statut-alerte">{p.nb_anomalies}</span> : '—'}</td>
                <td>
                  <Link className="btn btn-success" to={`/patients/${p.id}/mesures`}>Mesures</Link>
                  <Link className="btn btn-secondary" to={`/patients/modifier/${p.id}`}>Modifier</Link>
                  <button className="btn btn-danger" onClick={() => deletePatient(p.id)}>Supprimer</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}

      <div className="pagination">
        <button className="btn btn-secondary" disabled={meta.current_page <= 1} onClick={() => setPage(page - 1)}>Précédent</button>
        <span>Page {meta.current_page} / {meta.last_page}</span>
        <button className="btn btn-secondary" disabled={meta.current_page >= meta.last_page} onClick={() => setPage(page + 1)}>Suivant</button>
      </div>
    </div>
  );
}

export default PatientList;
