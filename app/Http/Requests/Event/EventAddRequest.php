<?php

namespace App\Http\Requests\Event;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventAddRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize input before validation.
     */
    protected function prepareForValidation(): void
    {
        $source = $this->input('training_source');

        if (is_string($source)) {
            $source = strtolower(trim($source));

            $this->merge([
                'training_source' => in_array($source, ['in-house', 'inhouse'], true)
                    ? 'in-house'
                    : $source,
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'training_source'         => ['required', Rule::in(['in-house', 'external'])],
            'title'                   => ['required', 'string', 'max:1000'],
            'venue'                   => ['required', 'string', 'max:1000'],
            'fee'                     => ['nullable', 'string', 'max:255'],
            'activity'                => ['nullable', 'string', 'max:255'],
            'mode'                    => ['nullable', 'string', 'max:255'],
            'source'                  => ['nullable', 'string', 'max:255'],
            'training_classification' => ['nullable', 'string', 'max:255'],
            'schedules'                 => ['required', 'array'],
            'schedules.*.schedule_date' => ['required', 'date_format:Y-m-d', 'distinct'],
            'schedules.*.time_in'       => ['required', 'date_format:h:i A'],
            'schedules.*.time_out'      => ['required', 'date_format:h:i A', 'after:schedules.*.time_in'],
            'conducted_by'                     => ['nullable', 'string', 'max:255'],
     
        ];

        return array_merge($rules, match ($this->input('training_source')) {
            'in-house' => $this->internalRules(),
            'external' => $this->externalRules(),
            default    => [],
        });
    }

    private function internalRules(): array
    {
        return [
            'activity_design'      => $this->fileRule(),
            'memo'                 => $this->fileRule(),
            'program_copy'         => $this->fileRule(),
            'speaker_profile'      => $this->fileRule(),
            'presentation'         => $this->fileRule('pdf,ppt,pptx', 20480),
            'pre_test_assessment'  => $this->fileRule('pdf,doc,docx'),
            'post_test_assessment' => $this->fileRule('pdf,doc,docx'),
        ];
    }

    private function externalRules(): array
    {
        return [
            'invitation'      => $this->fileRule(),
            'program_copy'    => $this->fileRule(),
            'speaker_profile' => $this->fileRule(),
        ];
    }

    private function fileRule(string $mimes = 'pdf,jpg,jpeg,png', int $maxKb = 10240): array
    {
        return ['required', 'file', "mimes:{$mimes}", "max:{$maxKb}"];
    }

    public function attributes(): array
    {
        return [
            'title'                => 'activity/training title',
            'memo'                 => 'memo/communication',
            'speaker_profile'      => 'speaker/provider profile',
            'presentation'         => 'modules/presentation',
            'pre_test_assessment'  => 'pre-test',
            'post_test_assessment' => 'post-test',
            'invitation'           => 'invitation/correspondence',
            'schedules.*.schedule_date' => 'schedule date',
            'schedules.*.time_in'       => 'time in',
            'schedules.*.time_out'      => 'time out',
            'conducted_by'                => 'conductor',
 
        ];
    }
}
