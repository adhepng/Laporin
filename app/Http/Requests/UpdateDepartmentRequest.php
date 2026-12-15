<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('departments', 'name')->ignore($this->route('department')),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'pic_name' => ['required', 'string', 'max:80'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama departemen wajib diisi.',
            'name.unique' => 'Nama departemen sudah digunakan.',
            'pic_name.required' => 'Nama penanggung jawab wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama departemen',
            'description' => 'deskripsi',
            'pic_name' => 'penanggung jawab',
        ];
    }
}
