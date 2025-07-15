<?php

namespace App\Http\Requests;

use App\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveTicketRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:ticket_categories,id',
            'status' => ['required', Rule::enum(TicketStatus::class)],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The ticket title is required.',
            'title.max' => 'The ticket title cannot exceed 255 characters.',
            'description.required' => 'The ticket description is required.',
            'category_id.required' => 'Please select a category for this ticket.',
            'category_id.exists' => 'The selected category does not exist.',
            'status.enum' => 'The status must be one of: open, in_progress, resolved.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'ticket title',
            'description' => 'ticket description',
            'category_id' => 'category',
            'status' => 'ticket status',
        ];
    }
} 