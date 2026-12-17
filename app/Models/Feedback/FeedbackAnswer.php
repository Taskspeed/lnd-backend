<?php

namespace App\Models\Feedback;

use Illuminate\Database\Eloquent\Model;

class FeedbackAnswer extends Model
{
    //

    protected $table = 'feedback_answers';

    protected $fillable = [

        'feedback_question_id',
        'nominated_employee_id',
        'answer_text',

    ];
    
}
