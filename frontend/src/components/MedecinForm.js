// src/components/MedecinForm.js
import React, { useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate } from 'react-router-dom';

// Champs partagés avec MedecinEdit (creation = true : on affiche l'aide sur l'envoi des identifiants)
export function MedecinFields({ form, onChange, creation }) {
  return (
    <>
      <div className="form-row">
        <div className="form-group"><label>Nom :</label><input name="nom" value={form.nom} onChange={onChange} required /></div>
        <div className="form-group"><label>Prénom :</label><input name="prenom" value={form.prenom} onChange={onChange} required /></div>
      </div>
      <div className="form-group">
        <label>E-mail (Gmail) du médecin :</label>
        <input name="email" type="email" value={form.email} onChange={onChange} required />
        {creation && <small className="aide">Cette adresse sert d'identifiant de connexion : les identifiants y seront envoyés.</small>}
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
  const [form, setForm] = useState({ nom: '', prenom: '', email: '', specialite: '', num_ordre: '' });

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.post('/medecins', form)
      .then(res => navigate('/medecins', {
        state: res.data.email_envoye
          ? { info: `Compte créé. Les identifiants ont été envoyés à ${form.email}.` }
          : { avertissement: "Compte créé, mais l'e-mail n'a pas pu être envoyé. Cliquez sur « Renvoyer les identifiants »." }
      }))
      .catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Ajouter un médecin</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <MedecinFields form={form} onChange={handleChange} creation />
      <p className="aide">Un mot de passe est généré automatiquement et envoyé par e-mail au médecin : vous n'avez pas à le saisir.</p>
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Enregistrer et envoyer les identifiants</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/medecins')}>Annuler</button>
      </div>
    </form>
  );
}

export default MedecinForm;