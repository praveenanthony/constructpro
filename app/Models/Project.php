<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'project_name',
        'client_id',
        'project_type',
        'project_location',
        'start_date',
        'finish_date',
        'project_size',
        'contract_value',
        'estimated_value',
        'actual_value',
        'status'
    ];

    // Relations
    public function members()
    {
        return $this->belongsToMany(Employee::class, 'project_members');
    }

    public function activities()
    {
        return $this->hasMany(ProjectActivity::class);
    }

    public function documents()
    {
        return $this->hasMany(ProjectDocument::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // In Project.php (model)
    public static function markOverdue()
    {
        $today = now()->toDateString();
        Project::where('status', '!=', 'complete')
            ->whereDate('finish_date', '<', $today)
            ->update(['status' => 'overdue']);
    }
}
