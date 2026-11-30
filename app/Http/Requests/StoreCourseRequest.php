<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    
    public function rules(): array
    {
        // On update, the route gives us the course being edited so its own code is allowed.
        $course = $this->route('course');
        
        return [
            'course_code' => [
                'required',
                'regex:/^[A-Z]{3}[0-9]{3}$/',
                Rule::unique('courses', 'course_code')->ignore($course?->id),
            ],
            'course_name' => ['required', 'string', 'max:150'],
            'credits' => ['required', 'integer', 'between:1,3'],
            'prerequisites' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_code.regex' => 'The course code must be three uppercase letters followed by three digits (e.g. ITT307).',
            'course_code.unique' => 'Another course already uses this course code.',
            'credits.integer' => 'Credits must be a whole number from 1 to 3.',
            'credits.between' => 'Credits must be a whole number from 1 to 3.',
        ];
    }
}
