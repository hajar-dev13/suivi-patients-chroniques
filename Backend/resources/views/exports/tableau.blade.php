<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e3a5f; }
        h1 { font-size: 18px; margin-bottom: 2px; }
        p.sous-titre { color: #64748b; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background: #1e3a5f; color: #ffffff; text-align: left; padding: 6px; }
        td { padding: 5px 6px; border-bottom: 1px solid #dbe3ee; }
        tr:nth-child(even) td { background: #f1f5f9; }
    </style>
</head>
<body>
    <h1>{{ $titre }}</h1>
    <p class="sous-titre">Généré le {{ $date }} par {{ $auteur }}</p>

    <table>
        <thead>
            <tr>
                @foreach ($entetes as $entete)
                    <th>{{ $entete }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($lignes as $ligne)
                <tr>
                    @foreach ($ligne as $cellule)
                        <td>{{ $cellule }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>