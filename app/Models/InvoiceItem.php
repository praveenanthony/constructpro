<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'activity_id',
        'amount',
    ];

    // 🔗 Each item belongs to an invoice
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // 🔗 Each item is linked to a project activity
    public function activity()
    {
        return $this->belongsTo(ProjectActivity::class);
    }
}
