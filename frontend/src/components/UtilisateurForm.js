// src/components/UtilisateurForm.js
import React, { useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate } from 'react-router-dom';
import { ROLES } from '../constants';

export function UtilisateurFields({ form, onChange, avecMotDePasse }) {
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
      <div className="form-group">
        <label>Rôle :</label>
        <select name="role" value={form.role} onChange={onChange}>
          {Object.entries(ROLES).map(([cle, libelle]) => <option key={cle} value={cle}>{libelle}</option>)}
        </select>
      </div>
    </>
  );
}

function UtilisateurForm() {
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ nom: '', prenom: '', email: '', password: '', role: 'PATIENT' });

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.post('/utilisateurs', form).then(() => navigate('/utilisateurs')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Ajouter un utilisateur</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <UtilisateurFields form={form} onChange={handleChange} avecMotDePasse />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Enregistrer</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/utilisateurs')}>Annuler</button>
      </div>
    </form>
  );
}

export default UtilisateurForm;
