<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:30',
            'description' => 'required|max:100',
            'hours' => 'required|integer|max:10',
            'price' => 'required|numeric|min:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ];
    }
}
