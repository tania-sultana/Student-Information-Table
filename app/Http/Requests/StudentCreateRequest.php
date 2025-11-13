<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentCreateRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // dd($this->student);
        $student = $this->student;
        return [
            'name' => 'required',
            'roll' => 'required|unique:students,roll,' . $student?->id,
            'address' => 'required',
            'phone' => 'required',
        ];
    }
}
