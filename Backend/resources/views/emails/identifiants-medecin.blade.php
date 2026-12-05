<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; background: #f1f5f9; padding: 24px; color: #1e3a5f;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #dbe3ee; border-radius: 8px; overflow: hidden;">
        <div style="background: #1e3a5f; color: #ffffff; padding: 16px 24px; font-size: 18px;">
            <strong>Suivi des Patients</strong>
        </div>

        <div style="padding: 24px;">
            <p style="font-size: 16px; margin: 0 0 12px;">
                Bonjour Dr {{ $medecin->user->prenom }} {{ $medecin->user->nom }},
            </p>

            @if ($reinitialisation)
                <p style="line-height: 1.5; margin: 0 0 16px;">
                    Vos identifiants ont été réinitialisés. <strong>Votre ancien mot de passe ne fonctionne plus.</strong>
                </p>
            @else
                <p style="line-height: 1.5; margin: 0 0 16px;">
                    Votre compte médecin a été créé sur la plateforme de suivi des patients chroniques.
                    Voici les informations pour vous connecter.
                </p>
            @endif

            <table style="width: 100%; border-collapse: collapse; margin: 0 0 20px;">
                <tr>
                    <td style="padding: 8px 0; color: #64748b; width: 40%;">Adresse de connexion</td>
                    <td style="padding: 8px 0;"><strong>{{ $medecin->user->email }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Mot de passe</td>
                    <td style="padding: 8px 0;">
                        <strong style="font-family: Consolas, monospace; font-size: 16px; background: #f1f5f9; padding: 3px 10px; border-radius: 4px;">{{ $motDePasse }}</strong>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Spécialité</td>
                    <td style="padding: 8px 0;">{{ $medecin->specialite }}</td>
                </tr>
                @if ($medecin->num_ordre)
                    <tr>
                        <td style="padding: 8px 0; color: #64748b;">N° d'ordre</td>
                        <td style="padding: 8px 0;">{{ $medecin->num_ordre }}</td>
                    </tr>
                @endif
            </table>

            <p style="margin: 0 0 20px;">
                <a href="{{ config('suivi.front_url') }}" style="background: #2563eb; color: #ffffff; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-size: 14px;">
                    Ouvrir l'application
                </a>
            </p>
            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px;">
                Adresse de l'application : {{ config('suivi.front_url') }}
            </p>

            <p style="line-height: 1.5; margin: 0 0 8px;">Une fois connecté, vous pouvez :</p>
            <ul style="line-height: 1.6; margin: 0 0 20px; padding-left: 20px;">
                <li>ajouter vos patients et suivre leurs mesures,</li>
                <li>recevoir les alertes en cas de valeur anormale,</li>
                <li>prescrire des traitements avec leurs rappels,</li>
                <li>planifier et suivre les consultations.</li>
            </ul>

            <p style="font-size: 13px; color: #b45309; line-height: 1.5; margin: 0;">
                Conseils de sécurité : ne communiquez ce mot de passe à personne et supprimez cet e-mail
                après l'avoir noté. Si vous n'attendiez pas ce message, contactez l'administrateur.
            </p>
        </div>
    </div>
</body>
</html>