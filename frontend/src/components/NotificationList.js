// src/components/NotificationList.js
import React, { useEffect, useState } from 'react';
import api, { getErreur } from '../api';
import { formatDate } from '../constants';

const CLASSES = { ALERTE: 'statut-alerte', RAPPEL: 'statut-attente', CONSULTATION: 'statut-ok', INFO: 'statut-neutre' };

function NotificationList() {
  const [notifications, setNotifications] = useState([]);
  const [version, setVersion] = useState(0);
  const [erreur, setErreur] = useState('');

  useEffect(() => {
    api.get('/notifications').then(res => setNotifications(res.data)).catch(e => setErreur(getErreur(e)));
  }, [version]);

  const marquerLue = id => {
    api.post(`/notifications/${id}/lue`).then(() => {
      setVersion(v => v + 1);
      window.dispatchEvent(new Event('notifications-maj')); // met à jour la pastille du menu
    }).catch(e => setErreur(getErreur(e)));
  };

  return (
    <div className="liste">
      <h2>Notifications et rappels ({notifications.length})</h2>
      {erreur && <div className="error-message">{erreur}</div>}
      {notifications.length === 0 ? (
        <div className="aucun"><p>Aucune notification</p></div>
      ) : (
        <ul className="notifications">
          {notifications.map(n => (
            <li key={n.id} className={n.lue ? 'lue' : 'non-lue'}>
              <span className={`badge ${CLASSES[n.type]}`}>{n.type}</span>
              <span className="contenu">{n.contenu}</span>
              <span className="date">{formatDate(n.date_envoi)}</span>
              {!n.lue && <button className="btn btn-secondary" onClick={() => marquerLue(n.id)}>Marquer comme lue</button>}
            </li>
          ))}
        </ul>
      )}
    </div>
  );
}

export default NotificationList;
