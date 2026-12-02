<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    /** Client-visible progress history, newest first. */
    public function updates()
    {
        return $this->hasMany(InquiryUpdate::class)->latest('id');
    }

    public function typeLabel(): string
    {
        return config('united.inquiry_types.'.$this->type, ucfirst($this->type));
    }

    public function statusLabel(): string
    {
        return config('united.inquiry_statuses.'.$this->status, ucfirst($this->status));
    }

    /** Builds a reference such as UT-26-000123 once the row has an id. */
    public static function makeReference(int $id): string
    {
        return 'UT-'.now()->format('y').'-'.str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Normalises a phone number for comparison: digits only, last 10 digits,
     * so "+880 1712 888590" and "01712888590" match.
     */
    public static function normalisePhone(?string $phone): string
    {
        return substr(preg_replace('/\D+/', '', (string) $phone), -10);
    }
}
