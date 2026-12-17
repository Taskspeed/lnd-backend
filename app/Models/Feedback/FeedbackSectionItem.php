<?php

namespace App\Models\Feedback;

use Illuminate\Database\Eloquent\Model;

class FeedbackSectionItem extends Model
{
    //

       protected $table = 'feedback_section_items';

    protected $fillable = [

        'feedback_section_id',
        'title',
        'description',
        'feedback_question_id',
        'sort_order'

    
    ];
}
