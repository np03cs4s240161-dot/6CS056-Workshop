<?php

namespace App\Http\Requests\Student;

use App\Models\Student;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends StoreStudentRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique(Student::class, 'email')->ignore($this->route('student')),
            ],
        ];
    }
}
