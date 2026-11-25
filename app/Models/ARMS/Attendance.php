<?php

namespace App\Models\ARMS;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    //

    protected $connection  = 'ARMS_DB';
    protected $table = 'tbleventhistory';
    public $timestamps = false;
protected $primaryKey = 'ID'; // ayon sa actual na column name
    protected $fillable = [
        'Event_ID',
        'Office',
        'fullname',
        'Controlno',
        'Designation',
        'Status',
        'Time', // 7:20 AM OR 1:00 PM 
        'Remarks'
    ];

}
