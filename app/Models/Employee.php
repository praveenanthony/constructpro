<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'emp_id',
        'f_name',
        'l_name',
        'dob',
        'address',
        'primary_contact',
        'secondary_contact',
        'nic',
        'nic_address',
        'hire_date',
        'profile_img',
        'nic_front_image',
        'nic_back_image',
    ];

    /**
     * Relationship: Employee belongs to a user
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_members');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function createdDocuments()
    {
        return $this->hasMany(ProjectDocument::class, 'created_by');
    }
}
