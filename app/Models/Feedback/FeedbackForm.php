<?php

namespace App\Models\Feedback;

use Illuminate\Database\Eloquent\Model;

class FeedbackForm extends Model
{
    //

    protected $table = 'feedback_forms';

    protected $fillable = [

        'event_schedule_id',
        'event_name',
        'title',
        'description',
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function feedbackQuestion()
    {

        return $this->hasMany(FeedbackQuestion::class);
    }
    public function feedbackSection()
    {

        return $this->hasMany(FeedbackSection::class);
    }
}
