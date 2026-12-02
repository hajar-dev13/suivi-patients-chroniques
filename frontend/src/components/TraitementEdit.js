// src/components/TraitementEdit.js
import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate, useParams } from 'react-router-dom';
import { TraitementFields } from './TraitementForm';
import { versInputDate } from '../constants';

function TraitementEdit() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ medicament: '', posologie: '', date_debut: '', date_fin: '' });

  useEffect(() => {
    api.get(`/traitements/${id}`)
      .then(res => setForm({ medicament: res.data.medicament, posologie: res.data.posologie,
        date_debut: versInputDate(res.data.date_debut), date_fin: versInputDate(res.data.date_fin) }))
      .catch(err => setErreur(getErreur(err)));
  }, [id]);

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.put(`/traitements/${id}`, form).then(() => navigate('/traitements')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Modifier un traitement</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <TraitementFields form={form} onChange={handleChange} />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Mettre à jour</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/traitements')}>Annuler</button>
      </div>
    </form>
  );
}

export default TraitementEdit;
