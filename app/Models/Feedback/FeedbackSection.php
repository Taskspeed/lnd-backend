<?php

namespace App\Models\Feedback;

use Illuminate\Database\Eloquent\Model;

class FeedbackSection extends Model
{

    protected $table = 'feedback_sections';

    protected $fillable = [

        'feedback_form_id',
        'title',
        'description',
        'sort_order'


    ];

    protected $casts = [
        'sort_order' => 'integer',
        'feedback_form_id' => 'integer'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];
}
