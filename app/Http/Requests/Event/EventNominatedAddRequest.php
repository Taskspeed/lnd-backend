<?php

namespace App\Http\Requests\Event;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EventNominatedAddRequest extends FormRequest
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
            'employee' => 'required|array|min:1',
            'employee.*.event_request_id' => 'required|integer|exists:event_requests,id',
            'employee.*.control_no' => 'required|string',
            'employee.*.nominate_reason' => 'required|string',
        ];
    }
}
