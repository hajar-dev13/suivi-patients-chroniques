// src/components/MedecinForm.js
import React, { useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate } from 'react-router-dom';

// Champs partagés avec MedecinEdit
export function MedecinFields({ form, onChange, avecMotDePasse }) {
  return (
    <>
      <div className="form-row">
        <div className="form-group"><label>Nom :</label><input name="nom" value={form.nom} onChange={onChange} required /></div>
        <div className="form-group"><label>Prénom :</label><input name="prenom" value={form.prenom} onChange={onChange} required /></div>
      </div>
      <div className="form-row">
        <div className="form-group"><label>Email :</label><input name="email" type="email" value={form.email} onChange={onChange} required /></div>
        {avecMotDePasse && (
          <div className="form-group"><label>Mot de passe :</label><input name="password" type="password" value={form.password} onChange={onChange} required minLength="6" /></div>
        )}
      </div>
      <div className="form-row">
        <div className="form-group"><label>Spécialité :</label><input name="specialite" value={form.specialite} onChange={onChange} placeholder="ex: Cardiologie" required /></div>
        <div className="form-group"><label>N° d'ordre :</label><input name="num_ordre" value={form.num_ordre} onChange={onChange} /></div>
      </div>
    </>
  );
}

function MedecinForm() {
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ nom: '', prenom: '', email: '', password: '', specialite: '', num_ordre: '' });

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.post('/medecins', form).then(() => navigate('/medecins')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Ajouter un médecin</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <MedecinFields form={form} onChange={handleChange} avecMotDePasse />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Enregistrer</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/medecins')}>Annuler</button>
      </div>
    </form>
  );
}

export default MedecinForm;