import React, { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import api, { getErreur } from '../api';

const versChamp = d => {
  if (!d) return '';
  if (!d.endsWith('Z')) return d.replace(' ', 'T').slice(0, 16);
  const date = new Date(d);
  return new Date(date - date.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
};

function ConsultationEdit() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [statut, setStatut] = useState('');
  const [form, setForm] = useState({ date_heure: '', type: 'Présentielle', motif: '', lien_visio: '', compte_rendu: '' });

  useEffect(() => {
    api.get(`/consultations/${id}`)
      .then(res => {
        const c = res.data.data || res.data;
        setStatut(c.statut);
        setForm({ date_heure: versChamp(c.date_heure), type: c.type, motif: c.motif,
          lien_visio: c.lien_visio || '', compte_rendu: c.compte_rendu || '' });
      })
      .catch(e => setErreur(getErreur(e)));
  }, [id]);

  const change = e => setForm({ ...form, [e.target.name]: e.target.value });
  const demande = statut === 'Demandée';

  const submit = async e => {
    e.preventDefault();
    setErreur('');
    try {
      await api.put(`/consultations/${id}`, { ...form, date_heure: form.date_heure || null });
      if (demande) await api.post(`/consultations/${id}/confirmer`);
      navigate('/consultations');
    } catch (err) {
      setErreur(getErreur(err));
    }
  };

  return (
    <form className="formulaire" onSubmit={submit}>
      <h2>{demande ? 'Fixer la date et confirmer' : 'Modifier la consultation'}</h2>
      {erreur && <div className="error-message">{erreur}</div>}

      <div className="form-group">
        <label>Date et heure :</label>
        <input type="datetime-local" name="date_heure" value={form.date_heure} onChange={change} required={demande} />
      </div>
      <div className="form-group">
        <label>Type :</label>
        <select name="type" value={form.type} onChange={change}>
          <option value="Présentielle">Présentielle</option>
          <option value="Téléconsultation">Téléconsultation</option>
        </select>
      </div>
      {form.type === 'Téléconsultation' && (
        <div className="form-group">
          <label>Lien du meet :</label>
          <input type="text" name="lien_visio" value={form.lien_visio} onChange={change} maxLength="255" required={demande} />
        </div>
      )}
      <div className="form-group">
        <label>Motif :</label>
        <input name="motif" value={form.motif} onChange={change} required />
      </div>
      {!demande && (
        <div className="form-group">
          <label>Compte rendu :</label>
          <textarea name="compte_rendu" value={form.compte_rendu} onChange={change} rows="4" />
        </div>
      )}

      <div className="form-actions">
        <button type="submit" className="btn btn-primary">{demande ? 'Enregistrer et confirmer' : 'Mettre à jour'}</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/consultations')}>Annuler</button>
      </div>
    </form>
  );
}

export default ConsultationEdit;