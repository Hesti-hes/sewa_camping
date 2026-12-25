<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_pelanggan' => ['required', 'string', 'max:150'],
            'no_whatsapp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'jenis_jaminan' => ['required', Rule::in(Booking::JENIS_JAMINAN)],
            'tanggal_ambil' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => [
                'required',
                'date',
                'after_or_equal:tanggal_ambil',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($this->filled('tanggal_ambil')) {
                        $ambil = Carbon::parse($this->input('tanggal_ambil'))->startOfDay();
                        $kembali = Carbon::parse($value)->startOfDay();

                        if ($ambil->diffInDays($kembali, false) > 14) {
                            $fail('Tanggal kembali maksimal 14 hari setelah tanggal ambil.');
                        }
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 150 karakter.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid (gunakan angka 8-20 digit).',
            'jenis_jaminan.required' => 'Jenis jaminan wajib dipilih.',
            'jenis_jaminan.in' => 'Jenis jaminan tidak valid.',
            'tanggal_ambil.required' => 'Tanggal ambil wajib diisi.',
            'tanggal_ambil.date' => 'Format tanggal ambil tidak valid.',
            'tanggal_ambil.after_or_equal' => 'Tanggal ambil tidak boleh sebelum hari ini.',
            'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tanggal_kembali.date' => 'Format tanggal kembali tidak valid.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal ambil.',
        ];
    }
}
