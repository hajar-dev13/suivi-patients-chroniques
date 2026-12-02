// src/components/ConsultationForm.js
import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

export function ConsultationFields({ form, onChange, estMedecin }) {
  return (
    <>
      <div className="form-row">
        <div className="form-group">
          <label>Type :</label>
          <select name="type" value={form.type} onChange={onChange}>
            <option>Présentielle</option><option>Téléconsultation</option>
          </select>
        </div>
        {estMedecin && (
          <div className="form-group"><label>Date et heure :</label><input name="date_heure" type="datetime-local" value={form.date_heure} onChange={onChange} required /></div>
        )}
      </div>
      <div className="form-group"><label>Motif :</label><input name="motif" value={form.motif} onChange={onChange} required /></div>
    </>
  );
}

function ConsultationForm() {
  const { user } = useAuth();
  const estMedecin = user.role === 'MEDECIN';
  const navigate = useNavigate();
  const [patients, setPatients] = useState([]);
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ patient_id: '', date_heure: '', type: 'Présentielle', motif: '' });

  useEffect(() => {
    if (!estMedecin) return;
    api.get('/patients', { params: { per_page: 100 } })
      .then(res => { setPatients(res.data.data); if (res.data.data[0]) setForm(f => ({ ...f, patient_id: res.data.data[0].id })); })
      .catch(e => setErreur(getErreur(e)));
  }, [estMedecin]);

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    // Patient : demande (statut « Demandée »). Médecin : planification (statut « Confirmée »).
    api.post('/consultations', form).then(() => navigate('/consultations')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>{estMedecin ? 'Planifier une consultation' : 'Demander une consultation'}</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      {estMedecin && (
        <div className="form-group">
          <label>Patient :</label>
          <select name="patient_id" value={form.patient_id} onChange={handleChange} required>
            {patients.map(p => <option key={p.id} value={p.id}>{p.prenom} {p.nom}</option>)}
          </select>
        </div>
      )}
      <ConsultationFields form={form} onChange={handleChange} estMedecin={estMedecin} />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">{estMedecin ? 'Planifier' : 'Envoyer la demande'}</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/consultations')}>Annuler</button>
      </div>
    </form>
  );
}

export default ConsultationForm;
