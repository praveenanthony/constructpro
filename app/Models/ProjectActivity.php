<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'activity',
        'price',
        'actual_price',
        'progress'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class, 'activity_id', 'id');
    }
}
