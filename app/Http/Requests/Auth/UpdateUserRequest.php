<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'username'    => 'required|string|unique:users,username,' . $this->route('userId'),
            'password' => 'nullable|string|min:5',
            'office' => 'required|string',
            'division' => 'nullable|string',
            'control_no' => 'required|string',
            'isActive' => 'nullable|boolean',
            'role'           => 'required|string|exists:roles,name',
            'permissions'    => 'nullable|array',
            'permissions.*'  => 'nullable|string|exists:permissions,name',
            
        ];
    }
}
