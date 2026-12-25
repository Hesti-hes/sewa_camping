<?php

namespace App\Http\Requests\Admin;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Booking|null $booking */
        $booking = $this->route('booking');
        $allowed = $booking ? $booking->allowedNextStatuses() : [];

        return [
            'status' => ['required', 'string', Rule::in($allowed)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status baru wajib dipilih.',
            'status.in' => 'Perubahan status tidak valid atau booking sudah berstatus final.',
        ];
    }
}
