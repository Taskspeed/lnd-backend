<?php

namespace App\Models\RSP;

use Illuminate\Database\Eloquent\Model;

class vwActive extends Model
{
    //

    protected $connection  = 'second_db';

    protected $table = 'vwActive';

    protected $casts = [
        'sg' => 'integer'
    ];


    public function xTraining()
    {
        return $this->hasMany(
            xTraining::class,
            'ControlNo', // foreign key on xTrainings table
            'ControlNo'  // local key on vwEmployee table
        );
    }

    public function xCivilService()
    {
        return $this->hasMany(
            xCivilService::class,
            'ControlNo', // foreign key on xTrainings table
            'ControlNo'  // local key on vwEmployee table
        );
    }

    public function   xTrainingHistory()
    {
        return $this->hasMany(
            xTraining::class,
            'ControlNo', // foreign key on xTrainings table
            'ControlNo'  // local key on vwEmployee table
        );
    }
}
