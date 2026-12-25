<?php

namespace App\Models;

use App\Models\Proposal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'profileName',
        'profileLocation',
        'expertise',
        'skill',
        'availability',
        'is_available',
        'resume',
        'TJM',
    ];



    public function proposals()
    {
        return $this->belongsToMany(Proposal::class);
    }


}
