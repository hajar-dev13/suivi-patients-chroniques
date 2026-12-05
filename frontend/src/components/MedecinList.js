// src/components/MedecinList.js
import React, { useEffect, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import api, { getErreur } from '../api';

// Administrateur : liste des médecins avec leur nombre de patients
function MedecinList() {
  const location = useLocation();
  const [medecins, setMedecins] = useState([]);
  const [version, setVersion] = useState(0);
  const [erreur, setErreur] = useState('');
  const [info, setInfo] = useState((location.state && location.state.info) || '');
  const [avertissement, setAvertissement] = useState((location.state && location.state.avertissement) || '');

  useEffect(() => {
    api.get('/medecins').then(res => setMedecins(res.data)).catch(e => setErreur(getErreur(e)));
  }, [version]);

  const effacerMessages = () => { setErreur(''); setInfo(''); setAvertissement(''); };

  const supprimer = m => {
    if (!window.confirm(`Supprimer le Dr ${m.prenom} ${m.nom} ?`)) return;
    effacerMessages();
    api.delete(`/medecins/${m.id}`)
      .then(() => setVersion(v => v + 1))
      .catch(e => setErreur(getErreur(e)));
  };

  // Génère un nouveau mot de passe et le renvoie par e-mail
  const renvoyer = m => {
    if (!window.confirm(`Générer un nouveau mot de passe et l'envoyer à ${m.email} ? L'ancien mot de passe ne fonctionnera plus.`)) return;
    effacerMessages();
    api.post(`/medecins/${m.id}/identifiants`)
      .then(res => setInfo(res.data.message))
      .catch(e => setErreur(getErreur(e)));
  };

  return (
    <div className="liste">
      <h2>Médecins ({medecins.length})</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      {avertissement && <div className="warning-message">{avertissement}</div>}
      {info && <div className="info-message">{info}</div>}
      <Link className="btn btn-primary" to="/medecins/ajouter">Ajouter un médecin</Link>

      {medecins.length === 0 ? (
        <div className="aucun"><p>Aucun médecin enregistré</p></div>
      ) : (
        <table className="tableau">
          <thead>
            <tr><th>Nom</th><th>Spécialité</th><th>N° d'ordre</th><th>Email</th><th>Patients</th><th>Actions</th></tr>
          </thead>
          <tbody>
            {medecins.map(m => (
              <tr key={m.id}>
                <td>Dr {m.prenom} {m.nom}</td>
                <td>{m.specialite}</td>
                <td>{m.num_ordre || '—'}</td>
                <td>{m.email}</td>
                <td><span className="badge statut-neutre">{m.nb_patients}</span></td>
                <td>
                  <Link className="btn btn-secondary" to={`/medecins/modifier/${m.id}`}>Modifier</Link>
                  <button className="btn btn-warning" onClick={() => renvoyer(m)}>Renvoyer les identifiants</button>
                  <button className="btn btn-danger" onClick={() => supprimer(m)}>Supprimer</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
}

export default MedecinList;