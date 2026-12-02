// src/components/PatientForm.js
import React, { useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate } from 'react-router-dom';

// Champs partagés avec PatientEdit
export function PatientFields({ form, onChange, avecMotDePasse }) {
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
        <div className="form-group"><label>Date de naissance :</label><input name="date_naissance" type="date" value={form.date_naissance} onChange={onChange} required /></div>
        <div className="form-group">
          <label>Sexe :</label>
          <select name="sexe" value={form.sexe} onChange={onChange}><option>Homme</option><option>Femme</option></select>
        </div>
      </div>
      <div className="form-row">
        <div className="form-group"><label>Téléphone :</label><input name="telephone" value={form.telephone} onChange={onChange} /></div>
        <div className="form-group"><label>Adresse :</label><input name="adresse" value={form.adresse} onChange={onChange} /></div>
      </div>
    </>
  );
}

function PatientForm() {
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({
    nom: '', prenom: '', email: '', password: '', date_naissance: '', sexe: 'Homme', telephone: '', adresse: ''
  });

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.post('/patients', form).then(() => navigate('/patients')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Ajouter un patient</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <PatientFields form={form} onChange={handleChange} avecMotDePasse />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Enregistrer</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/patients')}>Annuler</button>
      </div>
    </form>
  );
}

export default PatientForm;
