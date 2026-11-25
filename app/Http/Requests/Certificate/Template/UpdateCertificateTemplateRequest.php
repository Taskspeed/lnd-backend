<?php

namespace App\Http\Requests\Certificate\Template;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCertificateTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'design_config'                => ['required', 'array'],
            'design_config.canvasWidth'    => ['required', 'integer'],
            'design_config.canvasHeight'   => ['required', 'integer'],
            'design_config.elements'       => ['present', 'array'],
        ];
    }
}
