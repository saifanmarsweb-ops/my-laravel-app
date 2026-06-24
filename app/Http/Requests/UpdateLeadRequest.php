<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeadRequest extends FormRequest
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
        $lead = $this->route('lead');

        return [
            //
            'name' => ['required', 'string', 'max:255', 'min:2'],
            'email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/',
                Rule::unique('leads', 'email')->ignore($lead?->id),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[\d\s\+\-\(\)]+$/'],
            'source_id' => ['required', 'integer', 'exists:sources,id'],
            'status_id' => ['required', 'integer', 'exists:statuses,id'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'follow_up_date' => ['nullable', 'date', 'date_format:Y-m-d', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.min' => 'Name must be at least 2 characters.',
            'email.regex' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already associated with another lead.',
            'phone.regex' => 'Please enter a valid phone number.',
            'source_id.integer' => 'Invalid source selected.',
            'status_id.integer' => 'Invalid status selected.',
            'assigned_to.integer' => 'Invalid user selected.',
            'follow_up_date.date_format' => 'Follow-up date must be in YYYY-MM-DD format.',
            'follow_up_date.after_or_equal' => 'Follow-up date cannot be in the past.',
            'notes.min' => 'Notes must be at least 10 characters if provided.',
            'notes.max' => 'Notes cannot exceed 1000 characters.',
        ];
    }
}
