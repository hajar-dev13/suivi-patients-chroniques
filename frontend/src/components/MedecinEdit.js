// src/components/MedecinEdit.js
import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate, useParams } from 'react-router-dom';
import { MedecinFields } from './MedecinForm';

function MedecinEdit() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ nom: '', prenom: '', email: '', specialite: '', num_ordre: '' });

  useEffect(() => {
    api.get(`/medecins/${id}`)
      .then(res => setForm({ nom: res.data.nom, prenom: res.data.prenom, email: res.data.email,
        specialite: res.data.specialite || '', num_ordre: res.data.num_ordre || '' }))
      .catch(err => setErreur(getErreur(err)));
  }, [id]);

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.put(`/medecins/${id}`, form).then(() => navigate('/medecins')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Modifier un médecin</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <MedecinFields form={form} onChange={handleChange} />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Mettre à jour</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/medecins')}>Annuler</button>
      </div>
    </form>
  );
}

export default MedecinEdit;