<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'department_id' => ['required', 'integer', Rule::exists('departments', 'id')],
            'title' => ['required', 'string', 'max:120'],
            'detail' => ['required', 'string', 'max:2000'],
            'priority' => ['required', Rule::in(Ticket::PRIORITIES)],
        ];
    }

    public function messages(): array
    {
        return [
            'department_id.required' => 'Pilih departemen tujuan.',
            'department_id.exists' => 'Departemen yang dipilih tidak tersedia.',
            'title.required' => 'Judul keluhan wajib diisi.',
            'detail.required' => 'Ceritakan detail kendalamu.',
            'priority.required' => 'Pilih prioritas tiket.',
            'priority.in' => 'Prioritas yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'department_id' => 'departemen',
            'title' => 'judul',
            'detail' => 'detail',
            'priority' => 'prioritas',
        ];
    }
}
