<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_code',
    'student_id',
    'buyer_name',
    'buyer_email',
    'buyer_phone',
    'is_attending',
    'category',
    'parent_tickets_qty',
    'upgrade_vip_qty',
    'extra_reguler_qty',
    'extra_vip_qty',
    'quantity',
    'total_amount',
    'status',
    'notes',
])]
class TicketOrder extends Model
{
    public function student(): BelongsTo
    {
        return $this->belongsTo(SchoolStudent::class, 'student_id');
    }

    protected function casts(): array
    {
        return [
            'student_id' => 'integer',
            'is_attending' => 'boolean',
            'parent_tickets_qty' => 'integer',
            'upgrade_vip_qty' => 'integer',
            'extra_reguler_qty' => 'integer',
            'extra_vip_qty' => 'integer',
            'quantity' => 'integer',
            'total_amount' => 'integer',
        ];
    }
}
