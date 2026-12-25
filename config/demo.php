<?php

/*
|--------------------------------------------------------------------------
| Mode démo (version publique du portfolio)
|--------------------------------------------------------------------------
|
| Activé avec DEMO_MODE=true dans le fichier .env.
| - Connexion en un clic aux comptes de démo depuis la page de connexion
| - Bandeau "Mode démo" sur toutes les pages
| - Lecture seule : aucune modification n'est enregistrée en base.
|   Les réponses aux propositions (accepter / refuser) sont simulées :
|   gardées dans la session du visiteur uniquement (App\Support\DemoSimulation)
| - Remise à zéro manuelle de la base si besoin : php artisan demo:reset
|
*/

return [

    'enabled' => (bool) env('DEMO_MODE', false),

    // Compte utilisé par le bouton "Je suis commercial"
    // ("Je suis client" propose ensuite de choisir parmi tous les clients)
    'accounts' => [
        'admin' => 'admin@digicom.test',
    ],

    // Token du lien public de démo : /propositions/public/{public_token}
    'public_token' => 'demo-pennarvor',

    // Routes qui restent utilisables en mode démo (requêtes POST/PUT/DELETE).
    // Les réponses aux propositions passent par ici mais sont simulées (aucune écriture en base).
    'allowed_routes' => [
        'login',
        'logout',
        'demo.login.admin',
        'demo.login.client',
        'client.proposals.validate-email',
        'client.proposals.accept',
        'client.proposals.refuse',
        'client.feedbacks.store',
        'client.proposals.appointment',
    ],

    // Champs de texte libre vidés sur les routes autorisées (personne ne peut "écrire")
    'stripped_fields' => [
        'comment',
    ],

];
