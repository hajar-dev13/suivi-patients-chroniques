import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import api, { getErreur } from '../api';
import { useAuth } from '../context/AuthContext';

const maintenant = () => new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 16);

function ConsultationForm() {
  const { user } = useAuth();
  const estMedecin = user.role === 'MEDECIN';
  const navigate = useNavigate();
  const [patients, setPatients] = useState([]);
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ patient_id: '', date_heure: '', type: 'Présentielle', motif: '', lien_visio: '' });

  useEffect(() => {
    if (!estMedecin) return;
    api.get('/patients', { params: { per_page: 100 } })
      .then(res => setPatients(res.data.data))
      .catch(e => setErreur(getErreur(e)));
  }, [estMedecin]);

  const change = e => setForm({ ...form, [e.target.name]: e.target.value });

  const submit = e => {
    e.preventDefault();
    const donnees = estMedecin ? form : { type: form.type, motif: form.motif };
    api.post('/consultations', donnees)
      .then(() => navigate('/consultations'))
      .catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={submit}>
      <h2>{estMedecin ? 'Planifier une consultation' : 'Demander une consultation'}</h2>
      {erreur && <div className="error-message">{erreur}</div>}

      {estMedecin && (
        <>
          <div className="form-group">
            <label>Patient :</label>
            <select name="patient_id" value={form.patient_id} onChange={change} required>
              <option value="">-- Choisir --</option>
              {patients.map(p => <option key={p.id} value={p.id}>{p.prenom} {p.nom}</option>)}
            </select>
          </div>
          <div className="form-group">
            <label>Date et heure :</label>
            <input type="datetime-local" name="date_heure" value={form.date_heure} min={maintenant()} onChange={change} required />
          </div>
        </>
      )}

      <div className="form-group">
        <label>Type :</label>
        <select name="type" value={form.type} onChange={change}>
          <option value="Présentielle">Présentielle</option>
          <option value="Téléconsultation">Téléconsultation</option>
        </select>
      </div>

      {estMedecin && form.type === 'Téléconsultation' && (
        <div className="form-group">
          <label>Lien du meet :</label>
          <input type="text" name="lien_visio" value={form.lien_visio} onChange={change} maxLength="255" required />
        </div>
      )}

      <div className="form-group">
        <label>Motif :</label>
        <input name="motif" value={form.motif} onChange={change} required />
      </div>

      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Enregistrer</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/consultations')}>Annuler</button>
      </div>
    </form>
  );
}

export default ConsultationForm;