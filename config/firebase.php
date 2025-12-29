<?php

return [
    'credentials' => [
        'file' => env('FIREBASE_CREDENTIALS', base_path('/opt/lampp/htdocs/gestion-etudiants/firebase-credentials.json')),
    ],

    'project_id' => env('FIREBASE_PROJECT_ID'),
];