import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';

function TransfertPatients() {
  const [medecins, setMedecins] = useState([]);
  const [source, setSource] = useState('');
  const [patient, setPatient] = useState('');
  const [cible, setCible] = useState('');
  const [erreur, setErreur] = useState('');
  const [succes, setSucces] = useState('');
  const [version, setVersion] = useState(0);

  useEffect(() => {
    api.get('/dashboard')
      .then(res => setMedecins(res.data.par_medecin || []))
      .catch(e => setErreur(getErreur(e)));
  }, [version]);

  const medecinSource = medecins.find(m => m.id === Number(source));

  const handleSubmit = e => {
    e.preventDefault();
    setErreur('');
    setSucces('');
    if (patient === 'tous' && !window.confirm('Transférer tous les patients de ce médecin ?')) return;

    const url = patient === 'tous' ? `/medecins/${source}/transfert` : `/patients/${patient}/transfert`;

    api.post(url, { medecin_id: Number(cible) })
      .then(res => {
        setSucces(res.data.message);
        setPatient('');
        setCible('');
        setVersion(v => v + 1);
      })
      .catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Transférer des patients</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      {succes && <div className="success-message">{succes}</div>}

      <div className="form-group">
        <label>Médecin actuel :</label>
        <select value={source} onChange={e => { setSource(e.target.value); setPatient(''); setCible(''); }} required>
          <option value="">-- Choisir --</option>
          {medecins.map(m => <option key={m.id} value={m.id}>Dr {m.prenom} {m.nom} ({m.nb_patients})</option>)}
        </select>
      </div>

      <div className="form-group">
        <label>Patient :</label>
        <select value={patient} onChange={e => setPatient(e.target.value)} required disabled={!medecinSource}>
          <option value="">-- Choisir --</option>
          {medecinSource && medecinSource.patients.length > 0 && <option value="tous">Tous ses patients</option>}
          {medecinSource && medecinSource.patients.map(p => <option key={p.id} value={p.id}>{p.prenom} {p.nom}</option>)}
        </select>
      </div>

      <div className="form-group">
        <label>Nouveau médecin :</label>
        <select value={cible} onChange={e => setCible(e.target.value)} required disabled={!medecinSource}>
          <option value="">-- Choisir --</option>
          {medecins.filter(m => m.id !== Number(source)).map(m => (
            <option key={m.id} value={m.id}>Dr {m.prenom} {m.nom} — {m.specialite}</option>
          ))}
        </select>
      </div>

      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Transférer</button>
      </div>
    </form>
  );
}

export default TransfertPatients;