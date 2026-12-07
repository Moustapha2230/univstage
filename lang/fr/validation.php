<?php

// Messages d'erreur des formulaires en français (règles utilisées par UnivStage).
return [
    'accepted' => 'Le champ :attribute doit être accepté.',
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'date' => 'Le champ :attribute n\'est pas une date valide.',
    'after_or_equal' => 'Le champ :attribute doit être une date postérieure ou égale au :date.',
    'after' => 'Le champ :attribute doit être une date postérieure au :date.',
    'email' => 'Le champ :attribute doit être une adresse email valide.',
    'exists' => 'Le champ :attribute sélectionné n\'existe pas.',
    'file' => 'Le champ :attribute doit être un fichier.',
    'image' => 'Le champ :attribute doit être une image.',
    'in' => 'La valeur du champ :attribute n\'est pas valide.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'max' => [
        'file' => 'Le fichier :attribute ne doit pas dépasser :max Ko.',
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
    ],
    'mimes' => 'Le champ :attribute doit être un fichier de type : :values.',
    'min' => [
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
        'numeric' => 'Le champ :attribute doit être au moins :min.',
    ],
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'regex' => 'Le format du champ :attribute n\'est pas valide.',
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'unique' => 'Ce :attribute est déjà utilisé.',
    'custom' => [
        'telephone' => [
            'regex' => 'Numéro invalide : saisissez 8 chiffres commençant par 2, 3 ou 4 (ex : 36 12 34 56), avec ou sans +222.',
        ],
    ],
    'attributes' => [
        'nom' => 'nom', 'prenom' => 'prénom', 'email' => 'email',
        'password' => 'mot de passe', 'new_password' => 'nouveau mot de passe', 'current_password' => 'mot de passe actuel',
        'role' => 'type de compte', 'telephone' => 'numéro WhatsApp', 'titre' => 'titre', 'description' => 'description',
        'lieu' => 'lieu', 'date_debut' => 'date de début', 'date_fin' => 'date de fin', 'specialite' => 'spécialité',
        'cv' => 'CV', 'photo' => 'photo', 'motivation' => 'lettre de motivation', 'contenu' => 'message',
    ],
];
