<?php

namespace App\Models\Event;

use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    //

    protected $table = 'offices';


    protected $fillable = [
        'office_name'
    ];
     
    protected $appends = ['officeId'];
    protected $hidden = ['id'];

    public function getOfficeIdAttribute()
    {
        return $this->id;
    }
}
