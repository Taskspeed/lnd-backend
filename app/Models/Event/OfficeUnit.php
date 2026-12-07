<?php

namespace App\Models\Event;

use Illuminate\Database\Eloquent\Model;

class OfficeUnit extends Model
{
    //
    
    protected $table = 'office_units';


    protected $fillable = [
        'office_name',
        'division',
        'main_office',
        'sub_office'
    ];
     
    protected $appends = ['officeUnitId'];
    protected $hidden = ['id'];

    public function getOfficeUnitIdAttribute()
    {
        return $this->id;
    }
}
