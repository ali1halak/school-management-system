<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50',
            'email' => 'required|email|max:150|unique:students,email,' . $this->route('student'),
            'birth_date' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'classroom_id' => 'required|exists:classrooms,id',
        ];
    }
}
