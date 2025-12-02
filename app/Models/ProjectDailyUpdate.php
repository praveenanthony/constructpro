<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectDailyUpdate extends Model
{
    use HasFactory;

    // Table name (optional if follows Laravel convention)
    protected $table = 'project_daily_updates';

    // Fillable fields for mass assignment
    protected $fillable = [
        'project_id',
        'project_documents_id',
        'labor_payment',
        'equipment_amount',
        'date',
    ];

    /**
     * Relationships
     */

    // Project relationship
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Project document relationship
    public function document()
    {
        return $this->belongsTo(ProjectDocument::class, 'project_documents_id');
    }
}
