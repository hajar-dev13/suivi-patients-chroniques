// src/App.js
import React from 'react';
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider, useAuth } from './context/AuthContext';
import Layout from './components/Layout';
import Login from './components/Login';
import Dashboard from './components/Dashboard';
import PatientList from './components/PatientList';
import PatientForm from './components/PatientForm';
import PatientEdit from './components/PatientEdit';
import MesureList from './components/MesureList';
import MesureForm from './components/MesureForm';
import MesureEdit from './components/MesureEdit';
import TraitementList from './components/TraitementList';
import TraitementForm from './components/TraitementForm';
import TraitementEdit from './components/TraitementEdit';
import ConsultationList from './components/ConsultationList';
import ConsultationForm from './components/ConsultationForm';
import ConsultationEdit from './components/ConsultationEdit';
import NotificationList from './components/NotificationList';
import MedecinList from './components/MedecinList';
import MedecinForm from './components/MedecinForm';
import MedecinEdit from './components/MedecinEdit';
import TransfertPatients from './components/TransfertPatients';
import MonCompte from './components/MonCompte';

// Route accessible seulement si connecté (et avec le bon rôle)
function Protegee({ roles, children }) {
  const { user } = useAuth();
  if (!user) return <Navigate to="/login" replace />;
  if (roles && !roles.includes(user.role)) return <Navigate to="/" replace />;
  return children;
}

const P = 'PATIENT', M = 'MEDECIN', A = 'ADMIN';
const route = (path, roles, element) => (
  <Route path={path} element={<Protegee roles={roles}>{element}</Protegee>} />
);

function App() {
  return (
    <AuthProvider>
      <Router>
        <Routes>
          <Route path="/login" element={<Login />} />
          <Route element={<Protegee><Layout /></Protegee>}>
            <Route index element={<Dashboard />} />

            {route('patients', [M], <PatientList />)}
            {route('patients/ajouter', [M], <PatientForm />)}
            {route('patients/modifier/:id', [M], <PatientEdit />)}
            {route('patients/:id/mesures', [M], <MesureList />)}

            {route('mesures', [P], <MesureList />)}
            {route('mesures/ajouter', [P], <MesureForm />)}
            {route('mesures/modifier/:id', [P], <MesureEdit />)}

            {route('traitements', [P, M], <TraitementList />)}
            {route('traitements/ajouter', [M], <TraitementForm />)}
            {route('traitements/modifier/:id', [M], <TraitementEdit />)}

            {route('consultations', [P, M], <ConsultationList />)}
            {route('consultations/ajouter', [P, M], <ConsultationForm />)}
            {route('consultations/modifier/:id', [M], <ConsultationEdit />)}

            {route('notifications', [P, M], <NotificationList />)}

            {route('medecins', [A], <MedecinList />)}
            {route('medecins/ajouter', [A], <MedecinForm />)}
            {route('medecins/modifier/:id', [A], <MedecinEdit />)}
            {route('transferts', [A], <TransfertPatients />)}
            {route('compte', [M], <MonCompte />)}
          
          </Route>
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </Router>
    </AuthProvider>
  );
}

export default App;
