// src/components/PatientEdit.js
import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';
import { useNavigate, useParams } from 'react-router-dom';
import { PatientFields } from './PatientForm';
import { versInputDate } from '../constants';

function PatientEdit() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [erreur, setErreur] = useState('');
  const [form, setForm] = useState({
    nom: '', prenom: '', email: '', date_naissance: '', sexe: 'Homme', telephone: '', adresse: ''
  });

  useEffect(() => {
    api.get(`/patients/${id}`)
      .then(res => setForm({ ...res.data, date_naissance: versInputDate(res.data.date_naissance), telephone: res.data.telephone || '', adresse: res.data.adresse || '' }))
      .catch(err => setErreur(getErreur(err)));
  }, [id]);

  const handleChange = e => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = e => {
    e.preventDefault();
    api.put(`/patients/${id}`, form).then(() => navigate('/patients')).catch(err => setErreur(getErreur(err)));
  };

  return (
    <form className="formulaire" onSubmit={handleSubmit}>
      <h2>Modifier un patient</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      <PatientFields form={form} onChange={handleChange} />
      <div className="form-actions">
        <button type="submit" className="btn btn-primary">Mettre à jour</button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate('/patients')}>Annuler</button>
      </div>
    </form>
  );
}

export default PatientEdit;
