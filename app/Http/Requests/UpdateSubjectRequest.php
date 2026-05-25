<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isAdmin() || auth()->user()?->isTeacher();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $subjectId = $this->route('subject')?->id;
        $teacherRule = Rule::exists('users', 'id')->where('role', User::ROLE_TEACHER);

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', 'unique:subjects,code,' . $subjectId],
            'semester' => ['nullable', 'integer', 'min:1', 'max:12'],
            'credits' => ['nullable', 'integer', 'min:1', 'max:30'],
            'teacher_id' => [auth()->user()?->isAdmin() ? 'required' : 'nullable', 'integer', $teacherRule],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}