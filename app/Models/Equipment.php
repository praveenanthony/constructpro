<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_name_id',
        'equipment_model',
        'number',
        'borrow_date',
        'price',
        'equipment_condition',
        'equipment_img'
    ];

    // Inverse relation
    public function name()
    {
        return $this->belongsTo(EquipmentName::class, 'equipment_name_id');
    }
}
