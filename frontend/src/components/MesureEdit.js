// src/components/MesureEdit.js
import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate, useParams } from 'react-router-dom';
import { MesureFields } from './MesureForm';

function MesureEdit() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ type_mesure: 'Glycémie', valeur: '', commentaire: '' });

  useEffect(() => {
    api.get(`/mesures/${id}`)
      .then(res => setForm({ ...res.data, commentaire: res.data.commentaire || '' }))
      .catch(err => setErreur(getErreur(err)));
  }, [id]);

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.put(`/mesures/${id}`, form).then(() => navigate('/mesures')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Modifier une mesure</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <MesureFields form={form} onChange={handleChange} />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Mettre à jour</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/mesures')}>Annuler</button>
      </div>
    </form>
  );
}

export default MesureEdit;
