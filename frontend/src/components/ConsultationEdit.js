// src/components/ConsultationEdit.js
import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate, useParams } from 'react-router-dom';
import { ConsultationFields } from './ConsultationForm';
import { versInputDateTime } from '../constants';

function ConsultationEdit() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ date_heure: '', type: 'Présentielle', motif: '', compte_rendu: '' });

  useEffect(() => {
    api.get(`/consultations/${id}`)
      .then(res => setForm({ date_heure: versInputDateTime(res.data.date_heure), type: res.data.type,
        motif: res.data.motif, compte_rendu: res.data.compte_rendu || '' }))
      .catch(err => setErreur(getErreur(err)));
  }, [id]);

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.put(`/consultations/${id}`, form).then(() => navigate('/consultations')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Modifier une consultation</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <ConsultationFields form={form} onChange={handleChange} estMedecin />
      <div className="form-group">
        <label>Compte rendu :</label>
        <textarea name="compte_rendu" rows="4" value={form.compte_rendu} onChange={handleChange} />
      </div>
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Mettre à jour</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/consultations')}>Annuler</button>
      </div>
    </form>
  );
}

export default ConsultationEdit;
