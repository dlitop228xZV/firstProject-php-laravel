<?php

namespace App\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', 'unique:groups,name'],
            'course' => ['required', 'integer', 'min:1', 'max:6'],
            'specialty' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название группы обязательно для заполнения.',
            'name.string' => 'Название группы должно быть строкой.',
            'name.max' => 'Название группы не должно превышать 50 символов.',
            'name.unique' => 'Группа с таким названием уже существует.',
            'course.required' => 'Курс обязателен для заполнения.',
            'course.integer' => 'Курс должен быть целым числом.',
            'course.min' => 'Курс не может быть меньше 1.',
            'course.max' => 'Курс не может быть больше 6.',
            'specialty.required' => 'Специальность обязательна для заполнения.',
            'specialty.string' => 'Специальность должна быть строкой.',
            'specialty.max' => 'Название специальности слишком длинное.',
        ];
    }
}
