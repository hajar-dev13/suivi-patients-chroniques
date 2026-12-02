// src/constants.js
export const TYPES_MESURE = {
  'Glycémie': 'g/L',
  'Tension systolique': 'mmHg',
  'Fréquence cardiaque': 'bpm',
  'Température': '°C',
  'Poids': 'kg'
};

export const ROLES = { PATIENT: 'Patient', MEDECIN: 'Médecin', ADMIN: 'Administrateur' };

// Laravel renvoie 'YYYY-MM-DD HH:mm:ss'
export const formatDate = (d) => (d ? new Date(String(d).replace(' ', 'T')).toLocaleString('fr-FR') : '—');
export const versInputDateTime = (d) => (d ? String(d).replace(' ', 'T').slice(0, 16) : '');
export const versInputDate = (d) => (d ? String(d).slice(0, 10) : '');
