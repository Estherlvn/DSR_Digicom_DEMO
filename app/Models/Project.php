<?php

namespace App\Models;

use App\Models\Need;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    /**
     * Les attributs modifiables en masse
     */
    protected $fillable = [
        'projectName',
        'projectDate',
        'projectDescription',
        'projectStatus',
        'created_by',
        'assigned_to',
    ];

    /**
     * Casts automatiques
     */
    protected $casts = [
        'projectStatus' => 'boolean',
        'projectDate' => 'date',
    ];

    /**
     * L'utilisateur (admin) qui a créé le projet
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * L'utilisateur (client) auquel le projet est assigné
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }


    // Les propositions associées au projet
    public function proposals()
    {
    return $this->hasMany(Proposal::class);
    }


}
