# Suivi des patients chroniques

Application web de suivi à distance des patients chroniques : saisie des mesures de santé avec alerte automatique du médecin, traitements et rappels, consultations et téléconsultations, notifications, tableau de bord et exports.

## Technologies

| Partie | Technologies |
|---|---|
| Front-end (`frontend/`) | React 18, react-router-dom, axios, CSS3 |
| Back-end (`Backend/`) | Laravel (API REST JSON), Sanctum (authentification par token) |
| Base de données | MySQL |
| Exports | maatwebsite/excel (Excel), barryvdh/laravel-dompdf (PDF) |

## Rôles

- **Patient** : saisit ses mesures, consulte ses traitements, demande des consultations, reçoit des notifications.
- **Médecin** : gère les patients, prescrit des traitements, planifie et suit les consultations, exporte les données.
- **Administrateur** : gère les utilisateurs et les rôles, consulte les statistiques, exporte les données.

## Prérequis

PHP 8.3 ou plus, Composer, MySQL, Node.js 20 ou plus (Laragon fournit PHP, Composer et MySQL).

## Installation du back-end

```bash
cd Backend
composer install
copy .env.example .env
php artisan key:generate
```

Créer la base `suivi_patients` (interclassement `utf8mb4_unicode_ci`), vérifier les accès dans `.env`, puis :

```bash
php artisan migrate:fresh --seed
php artisan serve
```

L'API répond sur http://127.0.0.1:8000/api.

## Installation du front-end

```bash
cd frontend
npm install
npm start
```

L'application s'ouvre sur http://localhost:3000.

## Comptes de test

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | admin@suivi.ma | admin123 |
| Médecin | medecin@suivi.ma | medecin123 |
| Patient | fatima@suivi.ma | patient123 |

## Principales routes de l'API

`POST /api/login`, `POST /api/logout`, `GET /api/me`, `GET /api/dashboard`, `/api/patients`, `/api/mesures`, `/api/traitements`, `/api/consultations`, `/api/notifications`, `/api/utilisateurs`, `GET /api/export/{patients|mesures|statistiques}?format=excel|pdf`.