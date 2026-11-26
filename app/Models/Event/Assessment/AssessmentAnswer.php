<?php

namespace App\Models\Event\Assessment;

use App\Models\Employee\NominatedEmployee;
use Illuminate\Database\Eloquent\Model;

class AssessmentAnswer extends Model
{
    //

    protected $table = 'assessment_answers';

    protected $fillable = [
        'assessment_question_id',
        'assessment_option_id',
        'nominated_employee_id',
        'answer_text',
        'is_correct',
        'earned_points',
    ];

   protected $hidden = [
     'created_at',
     'updated_at'
   ];


    protected $casts = [
        'is_correct'    => 'boolean',
        'earned_points' => 'integer',
        'nominated_employee_id' => 'integer',
        "assessment_question_id"  => 'integer',
        "assessment_option_id"  => 'integer',
    ];
public function employee()
{
    // Walang foreign key dati, kaya 'employee_id' ang hahanapin ng Laravel
    return $this->belongsTo(NominatedEmployee::class, 'nominated_employee_id');
}
}
