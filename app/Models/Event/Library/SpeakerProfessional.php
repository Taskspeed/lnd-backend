<?php

namespace App\Models\Event\Library;

use Illuminate\Database\Eloquent\Model;

class SpeakerProfessional extends Model
{
    //

    protected $table = 'speaker_professionals';

    protected $fillable = [

        'speaker_id',
        'current_occupation',
        'organization',
        'year_of_experience',
    ];
}
