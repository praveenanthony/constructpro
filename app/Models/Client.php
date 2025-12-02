<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'nic_no',
        'f_name',
        'l_name',
        'dob',
        'address',
        'gender',
        'primary_contact',
        'secondary_contact',
        'profile_img',
        'nic_img',
        'bank_img',
        'note',
    ];

    // Link to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
