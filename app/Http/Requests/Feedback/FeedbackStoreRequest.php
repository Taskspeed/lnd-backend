<?php

namespace App\Http\Requests\Feedback;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FeedbackStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
       return [
            'event_schedule_id' => ['required', 'integer', 'exists:event_schedules,id'],
            'event_name'        => ['nullable', 'string'],
            'title'             => ['required', 'string'],
            'description'       => ['nullable', 'string'],

            'sections'               => ['required', 'array', 'min:1'],
            'sections.*.title'       => ['nullable', 'string'],
            'sections.*.description' => ['nullable', 'string'],

            'sections.*.items'        => ['required', 'array', 'min:1'],
            'sections.*.items.*.type' => ['required', 'in:title_description,question'],

            // title_description block
            'sections.*.items.*.title'       => ['nullable', 'string', 'required_if:sections.*.items.*.type,title_description'],
            'sections.*.items.*.description' => ['nullable', 'string'],
            // question
            'sections.*.items.*.question'      => ['nullable', 'string', 'required_if:sections.*.items.*.type,question'],
            'sections.*.items.*.question_type' => ['nullable', 'in:rating,multiple_choice,check_box', 'required_if:sections.*.items.*.type,question'],
            'sections.*.items.*.is_required'   => ['nullable', 'boolean'],
            'sections.*.items.*.is_open'       => ['nullable', 'boolean'],

            // choices (only for multiple_choice, check_box)
            'sections.*.items.*.options'               => ['nullable', 'array', 'required_if:sections.*.items.*.question_type,multiple_choice,check_box', 'min:2'],
            'sections.*.items.*.options.*.option_text' => ['required', 'string'],
                    ];
    }
}
