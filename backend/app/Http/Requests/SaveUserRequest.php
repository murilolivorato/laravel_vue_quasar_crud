<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // You can add authorization logic here
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ];
        
        $emailRules = ['email', 'min:3', 'max:100'];
        
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $emailRules = ['sometimes'] + $emailRules;
            $user = $this->route('user');
            if ($user && $user->exists) {
                $emailRules[] = 'unique:users,email,' . $user->id;
            } else {
                $emailRules[] = 'unique:users,email';
            }
        } else {
            $emailRules = ['required'] + $emailRules;
            $emailRules[] = 'unique:users,email';
        }
        
        $rules['email'] = $emailRules;
        
        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The user name is required.',
            'name.max' => 'The user name cannot exceed 255 characters.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email address is already taken.',
            'password.required' => 'The password is required.',
            'password.min' => 'The password must be at least 8 characters long.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'user name',
            'email' => 'email address',
            'password' => 'password',
        ];
    }
} 