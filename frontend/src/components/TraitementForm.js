// src/components/TraitementForm.js
import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate } from 'react-router-dom';

export function TraitementFields({ form, onChange }) {
  return (
    <>
      <div className="form-row">
        <div className="form-group"><label>Médicament :</label><input name="medicament" value={form.medicament} onChange={onChange} required /></div>
        <div className="form-group"><label>Posologie :</label><input name="posologie" value={form.posologie} onChange={onChange} placeholder="ex: 1 comprimé matin et soir" required /></div>
      </div>
      <div className="form-row">
        <div className="form-group"><label>Début :</label><input name="date_debut" type="date" value={form.date_debut} onChange={onChange} required /></div>
        <div className="form-group"><label>Fin :</label><input name="date_fin" type="date" value={form.date_fin} min={form.date_debut} onChange={onChange} required /></div>
      </div>
    </>
  );
}

function TraitementForm() {
  const navigate = useNavigate();
  const [patients, setPatients] = useState([]);
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({
    patient_id: '', medicament: '', posologie: '',
    date_debut: new Date().toISOString().slice(0, 10), date_fin: '',
    frequence_rappel: 'Quotidien', heure_rappel: '08:00'
  });

  useEffect(() => {
    api.get('/patients', { params: { per_page: 100 } })
      .then(res => { setPatients(res.data.data); if (res.data.data[0]) setForm(f => ({ ...f, patient_id: res.data.data[0].id })); })
      .catch(e => setErreur(getErreur(e)));
  }, []);

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    // Laravel crée aussi le rappel (frequence_rappel / heure_rappel) et notifie le patient
    api.post('/traitements', form).then(() => navigate('/traitements')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Prescrire un traitement</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <div className="form-group">
        <label>Patient :</label>
        <select name="patient_id" value={form.patient_id} onChange={handleChange} required>
          {patients.map(p => <option key={p.id} value={p.id}>{p.prenom} {p.nom}</option>)}
        </select>
      </div>
      <TraitementFields form={form} onChange={handleChange} />
      <div className="form-row">
        <div className="form-group">
          <label>Fréquence du rappel :</label>
          <select name="frequence_rappel" value={form.frequence_rappel} onChange={handleChange}>
            <option>Quotidien</option><option>Hebdomadaire</option><option>Unique</option>
          </select>
        </div>
        <div className="form-group"><label>Heure du rappel :</label><input name="heure_rappel" type="time" value={form.heure_rappel} onChange={handleChange} /></div>
      </div>
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Prescrire</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/traitements')}>Annuler</button>
      </div>
    </form>
  );
}

export default TraitementForm;
