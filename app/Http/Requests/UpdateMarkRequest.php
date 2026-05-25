<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMarkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()?->isTeacher() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:users,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'score' => ['required', 'numeric', 'min:0'],
            'max_score' => ['required', 'numeric', 'min:0.01', 'gte:score'],
            'recorded_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'Please select a student.',
            'subject_id.required' => 'Please select a subject.',
            'score.required' => 'Score is required.',
            'score.numeric' => 'Score must be a valid number.',
            'score.min' => 'Score cannot be negative.',
            'max_score.required' => 'Maximum score is required.',
            'max_score.numeric' => 'Maximum score must be a valid number.',
            'max_score.gte' => 'Maximum score must be greater than or equal to the score.',
            'recorded_at.required' => 'Date is required.',
            'recorded_at.date' => 'Please enter a valid date.',
        ];
    }
}
