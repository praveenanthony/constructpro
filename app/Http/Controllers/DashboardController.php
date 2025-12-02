<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Project;
use App\Models\Equipment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        switch ($user->position) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'quality_supervisor':
                return redirect()->route('quality_supervisor.dashboard');
            case 'supervisor':
                return redirect()->route('supervisor.dashboard');
            case 'client':
                return redirect()->route('user.dashboard');
            default:
                return redirect()->route('')->with('error', 'Unauthorized access');
        }
    }

    public function admin()
    {
        $projectCount = Project::count();
        $contractCount = Project::sum('contract_value');
        $actualCount = Project::sum('actual_value');
        $revenue = $contractCount - $actualCount;

        $adminCount = User::where('position', 'admin')->count();
        $supervisorCount = User::where('position', 'supervisor')->count();
        $qualitySupervisorCount = User::where('position', 'quality_supervisor')->count();
        $clientCount = User::where('position', 'client')->count();

        // Count by each condition
        $excellentCount = Equipment::where('equipment_condition', 'Excellent')->count();
        $goodCount      = Equipment::where('equipment_condition', 'Good')->count();
        $poorCount      = Equipment::where('equipment_condition', 'Poor')->count();
        $brokenCount    = Equipment::where('equipment_condition', 'Broken')->count();

        $projects = Project::all();
        $inProgress = $projects->where('status', 'ongoing')->count();
        $completed = $projects->where('status', 'complete')->count();
        $overdue   = $projects->where('status', 'overdue')->count();

        $total = $projects->count();

        $labels = $projects->pluck('created_at')->map(function ($date) {
            return Carbon::parse($date)->format('M Y'); // Month + Year
        });

        $contract = $projects->pluck('contract_value');
        $estimated = $projects->pluck('estimated_value');
        $actual = $projects->pluck('actual_value');

        return view('pages.dashboard.admin', compact(
            'projectCount',
            'contractCount',
            'actualCount',
            'revenue',
            'adminCount',
            'supervisorCount',
            'qualitySupervisorCount',
            'clientCount',
            'excellentCount',
            'goodCount',
            'poorCount',
            'brokenCount',
            'inProgress',
            'completed',
            'overdue',
            'total',
            'projects',
            'labels',
            'contract',
            'estimated',
            'actual'
        ));
    }

    public function qualitySupervisor()
    {
        $employee = auth()->user()->employee;

        // Get projects assigned to this employee
        $projects = $employee->projects;

        // Calculate metrics based on these projects
        $projectCount = $projects->count();
        $contract = $projects->sum('contract_value');
        $actual = $projects->sum('actual_value');
        $revenue = $contract - $actual;

        return view('pages.dashboard.quality_supervisor', compact(
            'projectCount',
            'contract',
            'actual',
            'revenue'
        ));
    }

    public function supervisor()
    {
        $employee = auth()->user()->employee;

        // Get projects assigned to this employee
        $projects = $employee->projects;

        // Calculate metrics based on these projects
        $projectCount = $projects->count();
        $contract = $projects->sum('contract_value');
        $actual = $projects->sum('actual_value');
        $revenue = $contract - $actual;

        $complete = $projects->where('status', 'complete')->count();
        $ongoing  = $projects->where('status', 'ongoing')->count();
        $overdue  = $projects->where('status', 'overdue')->count();

        // Count by each condition
        $excellentCount = Equipment::where('equipment_condition', 'Excellent')->count();
        $goodCount      = Equipment::where('equipment_condition', 'Good')->count();
        $poorCount      = Equipment::where('equipment_condition', 'Poor')->count();
        $brokenCount    = Equipment::where('equipment_condition', 'Broken')->count();

        return view('pages.dashboard.supervisor', compact(
            'projectCount',
            'contract',
            'actual',
            'revenue',
            'complete',
            'ongoing',
            'overdue',
            'excellentCount',
            'goodCount',
            'poorCount',
            'brokenCount',
        ));
    }
}
