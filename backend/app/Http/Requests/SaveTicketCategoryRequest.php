<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveTicketCategoryRequest extends FormRequest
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
        $rules = ['required', 'string', 'max:255'];
        
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $category = $this->route('ticket_category');
            if ($category && $category->exists) {
                $rules[] = Rule::unique('ticket_categories', 'name')->ignore($category->id);
            } else {
                $rules[] = Rule::unique('ticket_categories', 'name');
            }
        } else {
            $rules[] = Rule::unique('ticket_categories', 'name');
        }
        
        return [
            'name' => $rules,
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The category name is required.',
            'name.max' => 'The category name cannot exceed 255 characters.',
            'name.unique' => 'This category name already exists.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'category name',
        ];
    }
} 