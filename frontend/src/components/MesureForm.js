// src/components/MesureForm.js
import React, { useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate } from 'react-router-dom';
import { TYPES_MESURE } from '../constants';

export function MesureFields({ form, onChange }) {
  return (
    <>
      <div className="form-row">
        <div className="form-group">
          <label>Type :</label>
          <select name="type_mesure" value={form.type_mesure} onChange={onChange}>
            {Object.keys(TYPES_MESURE).map(t => <option key={t}>{t}</option>)}
          </select>
        </div>
        <div className="form-group">
          <label>Valeur ({TYPES_MESURE[form.type_mesure]}) :</label>
          <input name="valeur" type="number" step="0.01" value={form.valeur} onChange={onChange} required />
        </div>
      </div>
      <div className="form-group">
        <label>Commentaire :</label>
        <input name="commentaire" value={form.commentaire} onChange={onChange} />
      </div>
    </>
  );
}

function MesureForm() {
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({ type_mesure: 'Glycémie', valeur: '', commentaire: '' });

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    // Si la mesure est anormale, Laravel alerte automatiquement le médecin
    api.post('/mesures', form).then(() => navigate('/mesures')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Saisir une mesure</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <MesureFields form={form} onChange={handleChange} />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Enregistrer</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/mesures')}>Annuler</button>
      </div>
    </form>
  );
}

export default MesureForm;
