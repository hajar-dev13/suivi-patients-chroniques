// src/components/UtilisateurEdit.js
import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate, useParams } from 'react-router-dom';
import { UtilisateurFields } from './UtilisateurForm';

function UtilisateurEdit() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ nom: '', prenom: '', email: '', role: 'PATIENT' });

  useEffect(() => {
    api.get(`/utilisateurs/${id}`)
      .then(res => setForm({ nom: res.data.nom, prenom: res.data.prenom, email: res.data.email, role: res.data.role }))
      .catch(err => setErreur(getErreur(err)));
  }, [id]);

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.put(`/utilisateurs/${id}`, form).then(() => navigate('/utilisateurs')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Modifier un utilisateur</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <UtilisateurFields form={form} onChange={handleChange} />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Mettre à jour</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/utilisateurs')}>Annuler</button>
      </div>
    </form>
  );
}

export default UtilisateurEdit;
