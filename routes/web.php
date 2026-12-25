<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoLoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ReclameController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProposalController;
use App\Http\Controllers\PublicProposalController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Client\ClientFeedbackController;
use App\Http\Controllers\Client\ClientProposalController;

Route::get('/', function () {
    return view('auth.login');
});

// Point d'entrée après connexion
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', CheckRole::class . ':admin'])->name('dashboard'); // réservé au commercial

// Routes accessibles uniquement aux utilisateurs connectés
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Connexion en un clic aux comptes de démo (actif seulement si DEMO_MODE=true)
Route::middleware(['guest', 'demo'])
    ->prefix('demo')
    ->name('demo.')
    ->controller(DemoLoginController::class)
    ->group(function () {
        Route::post('connexion/commercial', 'admin')->name('login.admin');
        Route::get('clients', 'clients')->name('clients');
        Route::post('connexion/client/{client}', 'client')->name('login.client');
    });


// Routes ADMIN
// Les URL sont en français (/admin/propositions/creer...), mais les NOMS de routes
// restent en anglais (admin.proposals.create...) : les vues n'ont pas besoin de changer.
Route::middleware(['auth', CheckRole::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('projets', ProjectController::class)
            ->names('projects')->parameters(['projets' => 'project']);
        Route::resource('clients', ClientController::class);
        Route::resource('candidats', CandidateController::class)
            ->names('candidates')->parameters(['candidats' => 'candidate']);
        Route::resource('propositions', ProposalController::class)
            ->names('proposals')->parameters(['propositions' => 'proposal']);
        Route::resource('reclames', ReclameController::class);
        Route::get('projets/{project}/propositions/creer', [ProposalController::class, 'createFromProject'])->name('projects.proposals.create');
        Route::get('clients/{client}/projets', [ProjectController::class, 'projectsByClient'])->name('clients.projects');
    });

// Routes CLIENT
Route::middleware(['auth', CheckRole::class . ':client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('propositions', [ClientProposalController::class, 'index'])->name('proposals.index');
        Route::get('propositions/{proposal}', [ClientProposalController::class, 'show'])->name('proposals.show');
        Route::post('propositions/{proposal}/retour', [ClientFeedbackController::class, 'store'])->name('feedbacks.store');
        Route::post('propositions/{proposal}/rendez-vous', [ClientProposalController::class, 'appointment'])->name('proposals.appointment');
    });

// Routes PUBLIQUES (consultation via token)
Route::prefix('propositions/public')
    ->middleware('logout.if.authenticated') // Permet de déconnecter une session
    ->name('client.proposals.')
    ->group(function () {
        Route::get('{token}', [PublicProposalController::class, 'show'])->name('public');
        Route::post('{token}/valider-email', [PublicProposalController::class, 'validateEmail'])->name('validate-email');
        Route::post('{token}/accepter', [PublicProposalController::class, 'accept'])->name('accept');
        Route::post('{token}/refuser', [PublicProposalController::class, 'refuse'])->name('refuse');
    });
