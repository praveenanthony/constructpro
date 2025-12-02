<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipmentName extends Model
{
    use HasFactory;

    protected $table = 'equipment_name';

    protected $fillable = ['name'];

    // One-to-Many relationship
    public function equipments()
    {
        return $this->hasMany(Equipment::class, 'equipment_name_id');
    }
}
