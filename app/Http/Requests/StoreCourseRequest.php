<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_code' => 'required|string|max:255',
            'course_name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1',
            'prerequisites' => 'nullable|string|max:2000',
            'description' => 'required|string|max:5000',
        ];
    }
}

