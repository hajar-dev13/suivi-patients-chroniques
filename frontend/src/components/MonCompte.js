import React, { useState } from 'react';
import api, { getErreur } from '../api';
import { useAuth } from '../context/AuthContext';

const VIDE = { ancien_mot_de_passe: '', mot_de_passe: '', mot_de_passe_confirmation: '' };

function MonCompte() {
  const { user } = useAuth();
  const [form, setForm] = useState(VIDE);
  const [erreur, setErreur] = useState('');
  const [succes, setSucces] = useState('');

  const change = e => setForm({ ...form, [e.target.name]: e.target.value });

  const submit = e => {
    e.preventDefault();
    setErreur('');
    setSucces('');
    api.put('/compte/mot-de-passe', form)
      .then(res => { setSucces(res.data.message); setForm(VIDE); })
      .catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={submit}>
      <h2>Mon compte</h2>
      <p>Dr {user.prenom} {user.nom} — {user.email}</p>
      {erreur && <div className="error-message">{erreur}</div>}
      {succes && <div className="success-message">{succes}</div>}

      <div className="form-group">
        <label>Mot de passe actuel :</label>
        <input type="password" name="ancien_mot_de_passe" value={form.ancien_mot_de_passe} onChange={change} required />
      </div>
      <div className="form-group">
        <label>Nouveau mot de passe (8 caractères, lettres et chiffres) :</label>
        <input type="password" name="mot_de_passe" value={form.mot_de_passe} onChange={change} minLength="8" required />
      </div>
      <div className="form-group">
        <label>Confirmer le nouveau mot de passe :</label>
        <input type="password" name="mot_de_passe_confirmation" value={form.mot_de_passe_confirmation} onChange={change} required />
      </div>

      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Changer le mot de passe</button>
      </div>
    </form>
  );
}

export default MonCompte;