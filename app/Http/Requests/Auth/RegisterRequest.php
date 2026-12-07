<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
        
            'name'     => 'required|string',
            'username'    => 'required|string|unique:users,username',
            'password' => 'required|string|min:5',
            'office' => 'required|string',
            'division' => 'nullable|string',
            'sub_office' => 'nullable|string',
            'control_no' => 'required|string',
            
            'role'           => 'required|string|exists:roles,name',
            
            'permissions'    => 'nullable|array',
            'permissions.*'  => 'nullable|string|exists:permissions,name',
        ];
    }
}
