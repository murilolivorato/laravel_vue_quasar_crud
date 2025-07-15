<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class DeleteUserRequest extends FormRequest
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
        return [
            // No validation rules needed for deletion, but you can add confirmation fields if needed
            // 'confirm' => 'required|boolean|accepted',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $user = $this->route('user');
            
            // Check if user has tickets
            if ($user->tickets()->count() > 0) {
                $validator->errors()->add('user', 'Cannot delete user that has tickets.');
            }
            
            // Check if user has ticket categories
            if ($user->ticketCategories()->count() > 0) {
                $validator->errors()->add('user', 'Cannot delete user that has ticket categories.');
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'user' => 'Cannot delete user that has tickets or categories.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation($validator): void
    {
        throw new ValidationException($validator);
    }
} 