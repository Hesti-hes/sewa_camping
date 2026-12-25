<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    public const STATUS_DIPESAN = 'dipesan';
    public const STATUS_DIAMBIL = 'diambil';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const JENIS_JAMINAN = [
        'KTP',
        'SIM',
        'KTM',
        'Kartu Pelajar',
    ];

    protected $fillable = [
        'kode_booking',
        'nama_pelanggan',
        'no_whatsapp',
        'jenis_jaminan',
        'tanggal_ambil',
        'tanggal_kembali',
        'lama_sewa',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ambil' => 'date',
            'tanggal_kembali' => 'date',
            'lama_sewa' => 'float',
        ];
    }

    public function bookingItems(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    /**
     * Daftar transisi status yang diizinkan sesuai PRD.
     */
    public function allowedNextStatuses(): array
    {
        return match ($this->status) {
            self::STATUS_DIPESAN => [self::STATUS_DIAMBIL, self::STATUS_DIBATALKAN],
            self::STATUS_DIAMBIL => [self::STATUS_SELESAI],
            default => [],
        };
    }

    public function isFinalStatus(): bool
    {
        return in_array($this->status, [self::STATUS_SELESAI, self::STATUS_DIBATALKAN], true);
    }
}
