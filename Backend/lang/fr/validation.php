<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être une chaîne de caractères.',
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'date' => "Le champ :attribute n'est pas une date valide.",
    'date_format' => 'Le champ :attribute ne respecte pas le format :format.',
    'in' => 'La valeur choisie pour :attribute est invalide.',
    'exists' => 'La valeur choisie pour :attribute est invalide.',
    'unique' => 'La valeur du champ :attribute est déjà utilisée.',
    'before' => 'Le champ :attribute doit être une date antérieure au :date.',
    'before_or_equal' => 'Le champ :attribute doit être une date antérieure ou égale au :date.',
    'after' => 'Le champ :attribute doit être une date postérieure au :date.',
    'after_or_equal' => 'Le champ :attribute doit être une date postérieure ou égale au :date.',

    'min' => [
        'numeric' => 'Le champ :attribute doit être supérieur ou égal à :min.',
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'max' => [
        'numeric' => 'Le champ :attribute ne peut pas dépasser :max.',
        'string' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
    ],
    'between' => [
        'numeric' => 'Le champ :attribute doit être compris entre :min et :max.',
        'string' => 'Le champ :attribute doit contenir entre :min et :max caractères.',
    ],

    // Messages sur mesure là où « today » ou « now » apparaîtraient tels quels
    'custom' => [
        'email' => [
            'email' => 'Cette adresse e-mail est invalide.',
            'unique' => 'Cette adresse e-mail est déjà utilisée.',
        ],
        'date_naissance' => [
            'before' => 'La date de naissance doit être dans le passé.',
        ],
        'date_mesure' => [
            'before_or_equal' => 'La date de la mesure ne peut pas être dans le futur.',
        ],
        'date_heure' => [
            'after' => 'La date et l\'heure doivent être dans le futur.',
        ],
    ],

    // Noms lisibles des champs
    'attributes' => [
        'medecin_id' => 'médecin',
        'nom' => 'nom',
        'prenom' => 'prénom',
        'email' => 'e-mail',
        'password' => 'mot de passe',
        'role' => 'rôle',
        'date_naissance' => 'date de naissance',
        'sexe' => 'sexe',
        'telephone' => 'téléphone',
        'adresse' => 'adresse',
        'specialite' => 'spécialité',
        'num_ordre' => "numéro d'ordre",
        'type_mesure' => 'type de mesure',
        'valeur' => 'valeur',
        'commentaire' => 'commentaire',
        'date_mesure' => 'date de la mesure',
        'patient_id' => 'patient',
        'medicament' => 'médicament',
        'posologie' => 'posologie',
        'date_debut' => 'date de début',
        'date_fin' => 'date de fin',
        'frequence_rappel' => 'fréquence du rappel',
        'heure_rappel' => 'heure du rappel',
        'type' => 'type',
        'motif' => 'motif',
        'date_heure' => 'date et heure',
        'compte_rendu' => 'compte rendu',
        'format' => 'format',
    ],
];