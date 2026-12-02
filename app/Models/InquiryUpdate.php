<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One entry in an inquiry's client-visible progress timeline. */
class InquiryUpdate extends Model
{
    protected $guarded = ['id'];

    public function statusLabel(): string
    {
        return config('united.inquiry_statuses.'.$this->status, ucfirst($this->status));
    }
}
