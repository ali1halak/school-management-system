<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50',
            'email' => 'required|email|max:150|unique:teachers,email,' . $this->route('teacher'),
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:100',
            'classroom_id' => 'required|exists:classrooms,id',
        ];
    }
}
