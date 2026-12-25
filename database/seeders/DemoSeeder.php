<?php

namespace Database\Seeders;

use App\Models\Reclame;
use App\Models\Candidate;
use App\Models\Feedback;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Données fictives pour la démo publique du portfolio.
 * Toutes les entreprises et personnes sont inventées.
 *
 * Les dates sont calculées à partir d'aujourd'hui : après chaque remise
 * à zéro (php artisan migrate:fresh --seed), la démo reste "fraîche".
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@digicom.test')->firstOrFail();

        // ---------------------------------------------------------------
        // CLIENTS (le premier est le compte de démo "client")
        // ---------------------------------------------------------------
        $pennarvor = User::where('email', 'client@digicom.test')->firstOrFail();

        $lizenn = $this->client('Lizenn Logistique', 'contact@lizenn-logistique.test', 'Mehdi S.', 'mehdi.s@lizenn-logistique.test', 'banners/lizenn.png');
        $morvent = $this->client('Morvent Énergies', 'contact@morvent-energies.test', 'Maëlle R.', 'maelle.r@morvent-energies.test', 'banners/morvent.png');
        $medilann = $this->client('Médilann Santé', 'contact@medilann-sante.test', 'Aïssatou T.', 'aissatou.t@medilann-sante.test', 'banners/medilann.png');

        // ---------------------------------------------------------------
        // PROJETS
        // ---------------------------------------------------------------
        $espaceClient = $this->project($admin, $pennarvor, 'Refonte espace client',
            "Refonte complète de l'espace client en ligne : nouvelle interface, parcours de souscription simplifié et accessibilité RGAA.", 20);
        $appPaiement = $this->project($admin, $pennarvor, 'Application de paiement mobile',
            "Création d'une application mobile de paiement sans contact pour les clients particuliers, avec authentification forte.", 45);
        $suiviLivraisons = $this->project($admin, $lizenn, 'Suivi des livraisons',
            "Plateforme de suivi des livraisons en temps réel entre les entrepôts de Rennes, Brest et Lorient.", 10);
        $dashboardEolien = $this->project($admin, $morvent, 'Tableau de bord éolien',
            "Tableau de bord de supervision des parcs éoliens en mer : production, alertes de maintenance et historique.", 30);
        $portailRdv = $this->project($admin, $medilann, 'Portail de rendez-vous',
            "Portail de prise de rendez-vous en ligne pour les centres de santé du Finistère.", -60, false);

        // ---------------------------------------------------------------
        // CANDIDATS
        // ---------------------------------------------------------------
        $ines = $this->candidate('Inès B.', 'Rennes', 'Développeuse full stack', 'Laravel, Vue.js, MySQL', 540, true);
        $thomas = $this->candidate('Thomas N.', 'Brest', 'Développeur mobile', 'Flutter, Kotlin, Swift', 500, false, 15);
        $nolwenn = $this->candidate('Nolwenn L.', 'Nantes', 'UX/UI designer', 'Figma, design system, RGAA', 480, true);
        $karim = $this->candidate('Karim H.', 'Vannes', 'Développeur back-end', 'Symfony, API REST, PostgreSQL', 490, false, 30);
        $fatou = $this->candidate('Fatou D.', 'Lorient', 'Data analyst', 'Python, Power BI, SQL', 580, true);
        $julien = $this->candidate('Julien M.', 'Saint-Malo', 'Chef de projet digital', 'Agilité, Scrum, Jira', 520, false, 45);
        $sofia = $this->candidate('Sofia F.', 'Quimper', 'Développeuse front-end', 'React, TypeScript, Tailwind', 450, true);
        $lucas = $this->candidate('Lucas K.', 'Rennes', 'DevOps', 'Docker, CI/CD, AWS', 560, false, 20);

        // ---------------------------------------------------------------
        // PROPOSITIONS
        // Le client de démo (Banque Pennarvor) a des propositions dans tous les états.
        // ---------------------------------------------------------------

        // En attente : le recruteur pourra l'accepter / la refuser (lien public connu)
        $this->proposal($admin, $espaceClient, $ines, 'Développeur full stack', 3, 'en attente', token: config('demo.public_token'));
        $this->proposal($admin, $espaceClient, $nolwenn, 'UX/UI designer', 2, 'en attente');
        $this->proposal($admin, $appPaiement, $thomas, 'Développeur mobile', 1, 'en attente');

        // Acceptée, avec rendez-vous fixé
        $this->proposal($admin, $espaceClient, $sofia, 'Développeur front-end', 9, 'accepté', appointmentInDays: 4);

        // Refusée, avec feedback
        $refused = $this->proposal($admin, $appPaiement, $lucas, 'DevOps', 12, 'refusé');
        $this->feedback($refused, 'trop_cher', 'Profil très intéressant, mais au-dessus du budget prévu pour ce lot.', 10);

        // Autres clients
        $this->proposal($admin, $suiviLivraisons, $karim, 'Développeur back-end', 4, 'en attente');
        $this->proposal($admin, $suiviLivraisons, $julien, 'Chef de projet', 7, 'accepté', appointmentInDays: 2);
        $this->proposal($admin, $dashboardEolien, $fatou, 'Data analyst', 5, 'accepté', appointmentInDays: 6);
        $refused = $this->proposal($admin, $dashboardEolien, $ines, 'Développeur full stack', 14, 'refusé');
        $this->feedback($refused, 'disponibilite_incompatible', 'Démarrage souhaité plus tôt.', 11);
        $refused = $this->proposal($admin, $portailRdv, $karim, 'Développeur back-end', 70, 'refusé');
        $this->feedback($refused, 'poste_pourvu', null, 65);

        // ---------------------------------------------------------------
        // RÉCLAMES (affichées sur la page publique d'une proposition)
        // Liens vers le domaine réservé .example : aucune vraie adresse.
        // ---------------------------------------------------------------
        $this->reclame('reclames/offre-data-ia.png', 'Nouveau', 'https://digicom.example/offre-data-ia', 1);
        $this->reclame('reclames/guide-tjm.png', 'Guide', 'https://digicom.example/guide-tjm', 2);
        $this->reclame('reclames/webinaire.png', 'Webinaire', 'https://digicom.example/webinaire', 3);
    }

    /**
     * Les réclames les plus récentes s'affichent en premier : $minutesAgo fixe l'ordre.
     */
    private function reclame(string $image, string $tag, string $url, int $minutesAgo): void
    {
        $reclame = Reclame::create(['image' => $image, 'tag' => $tag, 'url' => $url]);
        $reclame->timestamps = false;
        $reclame->forceFill(['created_at' => now()->subMinutes($minutesAgo), 'updated_at' => now()->subMinutes($minutesAgo)])->save();
    }

    private function client(string $name, string $email, string $contactName, string $contactEmail, string $banner): User
    {
        return User::updateOrCreate(['email' => $email], [
            'name' => $name,
            'role' => 'client',
            'password' => 'password',
            'contactName' => $contactName,
            'contactEmail' => $contactEmail,
            'banner' => $banner,
        ]);
    }

    private function project(User $admin, User $client, string $name, string $description, int $startsInDays, bool $active = true): Project
    {
        return Project::create([
            'projectName' => $name,
            'projectDate' => now()->addDays($startsInDays)->toDateString(),
            'projectDescription' => $description,
            'projectStatus' => $active,
            'created_by' => $admin->id,
            'assigned_to' => $client->id,
        ]);
    }

    private function candidate(string $name, string $location, string $expertise, string $skill, int $tjm, bool $availableNow, ?int $availableInDays = null): Candidate
    {
        return Candidate::create([
            'profileName' => $name,
            'profileLocation' => $location,
            'expertise' => $expertise,
            'skill' => $skill,
            'TJM' => $tjm,
            'is_available' => $availableNow,
            'availability' => $availableInDays ? now()->addDays($availableInDays)->toDateString() : null,
        ]);
    }

    private function proposal(User $admin, Project $project, Candidate $candidate, string $need, int $daysAgo, string $status, ?int $appointmentInDays = null, ?string $token = null): Proposal
    {
        return Proposal::create([
            'project_id' => $project->id,
            'candidate_id' => $candidate->id,
            'submitted_by' => $admin->id,
            'reviewed_by' => $project->assigned_to,
            'need' => $need,
            'proposalDate' => now()->subDays($daysAgo)->toDateString(),
            'proposalStatus' => $status,
            'appointment' => $appointmentInDays ? now()->addDays($appointmentInDays)->setTime(10, 0) : null,
            'proposalToken' => hash('sha256', $token ?? Str::random(40)),
        ]);
    }

    private function feedback(Proposal $proposal, string $choice, ?string $comment, int $daysAgo): void
    {
        Feedback::create([
            'proposal_id' => $proposal->id,
            'feedbackDate' => now()->subDays($daysAgo)->toDateString(),
            'feedbackChoice' => $choice,
            'comment' => $comment,
        ]);
    }
}
