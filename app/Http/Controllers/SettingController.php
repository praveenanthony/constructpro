<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\ProjectMember;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user()->employee; // Get the currently logged-in user
        return view('pages.setting.setting', compact('user'));
    }

    public function support()
    {
        return view('pages.support.support');
    }

    public function notification()
    {
        $user = auth()->user();
        $projectEstimate = collect(); // empty collection by default

        if ($user && $user->position === 'quality_supervisor') {
            // Get all project IDs where this employee is a member
            $projectIds = ProjectMember::where('employee_id', $user->employee->id)
                ->pluck('project_id');

            // Get all projects with estimated_value = 0 for those IDs
            $projectEstimate = Project::whereIn('id', $projectIds)
                ->where(function ($query) {
                    $query->where('estimated_value', 0)
                        ->orWhereNull('estimated_value');
                })
                ->get();
        }

        return view('pages.notification.notification', compact('projectEstimate'));
    }
}
