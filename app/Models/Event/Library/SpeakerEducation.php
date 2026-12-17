<?php

namespace App\Models\Event\Library;

use Illuminate\Database\Eloquent\Model;

class SpeakerEducation extends Model
{
    //
    protected $table = 'speaker_educations';

    protected $fillable = [

        'speaker_id',
        'primary',
        'secondary',
        'trade_course',
        'college',
        'graduate_studies',
    ];
}
