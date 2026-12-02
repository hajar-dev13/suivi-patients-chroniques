// src/components/UtilisateurList.js
import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import api, { getErreur } from '../api';
import { useAuth } from '../context/AuthContext';
import { ROLES, formatDate } from '../constants';

function UtilisateurList() {
  const { user } = useAuth();
  const [utilisateurs, setUtilisateurs] = useState([]);
  const [version, setVersion] = useState(0);
  const [erreur, setErreur] = useState('');

  useEffect(() => {
    api.get('/utilisateurs').then(res => setUtilisateurs(res.data)).catch(e => setErreur(getErreur(e)));
  }, [version]);

  const changerRole = (id, role) => {
    api.put(`/utilisateurs/${id}`, { role }).then(() => setVersion(v => v + 1)).catch(e => setErreur(getErreur(e)));
  };
  const supprimer = id => {
    if (!window.confirm('Supprimer cet utilisateur et toutes ses données ?')) return;
    api.delete(`/utilisateurs/${id}`).then(() => setVersion(v => v + 1)).catch(e => setErreur(getErreur(e)));
  };

  return (
    <div className="liste">
      <h2>Utilisateurs et rôles ({utilisateurs.length})</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <Link className="btn btn-primary" to="/utilisateurs/ajouter">Ajouter un utilisateur</Link>
      <table className="tableau">
        <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Créé le</th><th>Actions</th></tr></thead>
        <tbody>
          {utilisateurs.map(u => (
            <tr key={u.id}>
              <td>{u.prenom} {u.nom}</td>
              <td>{u.email}</td>
              <td>
                <select value={u.role} disabled={u.id === user.id} onChange={e => changerRole(u.id, e.target.value)}>
                  {Object.entries(ROLES).map(([cle, libelle]) => <option key={cle} value={cle}>{libelle}</option>)}
                </select>
              </td>
              <td>{formatDate(u.created_at)}</td>
              <td>
                <Link className="btn btn-secondary" to={`/utilisateurs/modifier/${u.id}`}>Modifier</Link>
                <button className="btn btn-danger" disabled={u.id === user.id} onClick={() => supprimer(u.id)}>Supprimer</button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

export default UtilisateurList;
