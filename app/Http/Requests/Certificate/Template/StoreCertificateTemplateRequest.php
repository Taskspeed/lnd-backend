<?php

namespace App\Http\Requests\Certificate\Template;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCertificateTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
     public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'template_name'        => trim((string) $this->input('template_name')),
            'description' => $this->filled('description') ? trim($this->input('description')) : null,
            'orientation' => strtolower((string) $this->input('orientation')),
        ]);
    }

    public function rules(): array
    {
        return [
            'template_name'            => ['required', 'string',],
            'description'     => ['nullable', 'string', 'max:1000'],
            'file'            => ['required', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:10240'], // 10 MB
            'background_type' => ['required', 'in:pdf,image'],
            'orientation'     => ['required', 'in:landscape,portrait'],
            'page_size'       => ['required', 'string', 'max:20'],
            'canvas_width'    => ['required', 'integer', 'min:1'],
            'canvas_height'   => ['required', 'integer', 'min:1'],
            'design_config' => ['nullable', 'json'],
        ];
    }
}
