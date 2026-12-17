<?php

namespace App\Services\Feedback;

use App\Models\Feedback\FeedbackForm;
use App\Models\Feedback\FeedbackQuestion;
use App\Models\Feedback\FeedbackQuestionOption;
use App\Models\Feedback\FeedbackSection;
use App\Models\Feedback\FeedbackSectionItem;
use Illuminate\Support\Facades\DB;

class FeedbackService
{

    public function getFeedBack(int $feedbackId)
    {

        $feedback = FeedbackForm::with(['feedbackQuestion', 'feedbackSection'])->find($feedbackId);
        return $feedback;
    }


    public function feedbackStore(array $validated): FeedbackForm
    {
        return DB::transaction(function () use ($validated) {

            $form = FeedbackForm::create([
                'event_schedule_id' => $validated['event_schedule_id'],
                'event_name'        => $validated['event_name'] ?? null,
                'title'             => $validated['title'],
                'description'       => $validated['description'] ?? null,
            ]);

            foreach ($validated['sections'] as $sectionIndex => $sectionData) {

                $section = FeedbackSection::create([
                    'feedback_form_id' => $form->id,
                    'title'            => $sectionData['title'] ?? null,
                    'description'      => $sectionData['description'] ?? null,
                    'sort_order'       => $sectionIndex,
                ]);

                foreach ($sectionData['items'] as $itemIndex => $itemData) {

                    $questionId = null;
                    $title = null;
                    $description = null;

                    if ($itemData['type'] === 'question') {

                        $question = FeedbackQuestion::create([
                            'feedback_form_id' => $form->id,
                            'question'         => $itemData['question'],
                            'question_type'    => $itemData['question_type'],
                            'is_required'      => $itemData['is_required'] ?? false,
                            'is_open'          => $itemData['is_open'] ?? false,
                            'sort_order'       => $itemIndex,
                        ]);

                        foreach ($itemData['options'] ?? [] as $optionIndex => $option) {
                            FeedbackQuestionOption::create([
                                'feedback_question_id' => $question->id,
                                'option_text'          => $option['option_text'],
                                'sort_order'           => $optionIndex,
                            ]);
                        }


                        $questionId = $question->id;
                    } else {
                        $title = $itemData['title'];
                        $description = $itemData['description'] ?? null;
                    }

                    FeedbackSectionItem::create([
                        'feedback_section_id'  => $section->id,
                        'title'                => $title,
                        'description'          => $description,
                        'feedback_question_id' => $questionId,
                        'sort_order'           => $itemIndex,
                    ]);
                }
            }

            return $form;
        });
    }
}
