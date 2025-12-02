<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'client_id',
        'invoice_number',
        'subtotal',
        'discount',
        'total',
    ];

    // 🔗 Each invoice belongs to a project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // 🔗 Each invoice belongs to a client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // 🔗 Each invoice has many invoice items
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
