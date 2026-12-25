<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'contactName',
        'contactEmail',
        'banner',
    ];
    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // Accessor pour centraliser la logique : application bannière par défaut pour un client
    public function getBannerUrlAttribute(): string
    {
        return asset('storage/' . ($this->banner ?? 'banners/default.png'));
    }


    // Relation entre un utilisateur (admin) et les projets qu’il a créés
    public function projectsCreated()
    {
        // Un utilisateur (admin) peut avoir plusieurs projets associés - via le champ `created_by`
        return $this->hasMany(Project::class, 'created_by');
    }


    // Relation entre un utilisateur (client) et les projets qui lui sont assignés
    public function projectsAssigned()
    {
        // Un utilisateur (client) peut être assigné à plusieurs projets - via le champ `assigned_to`
        return $this->hasMany(Project::class, 'assigned_to');
    }


    // Relation entre un utilisateur (client) et les propositions qui lui sont faites - via le champ 'reviewed_by'
    public function proposalsReviewed()
    {
        return $this->hasMany(Proposal::class, 'reviewed_by');
    }

    // Relation entre un utilisateur (admin) et les propositions qu’il a soumises
    public function proposalsSubmitted()
    {
        return $this->hasMany(Proposal::class, 'submitted_by');
    }


}
