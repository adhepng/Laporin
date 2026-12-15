<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(Ticket::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Pilih status tiket.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ];
    }
}
