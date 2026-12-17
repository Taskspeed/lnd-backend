<?php

namespace App\Models\Feedback;

use Illuminate\Database\Eloquent\Model;

class FeedbackQuestion extends Model
{
    //

    protected $table = 'feedback_questions';

    protected $fillable = [

        'feedback_form_id',
        'question',
        'question_type',
        'is_required',
        'is_open',
        'sort_order',
    ];

    protected $casts = [
          'feedback_form_id' => 'integer',
           'feedback_form_id' => 'integer',
            'feedback_form_id' => 'integer',
    ];

       protected $hidden = [
        'created_at',
        'updated_at'
    ];

  
}
