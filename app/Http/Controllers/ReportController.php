<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // Get latest 5 projects for chart
        $project = Project::latest()->take(5)->get();

        // Get all projects with their activities
        $projects = Project::with('activities')->get();

        // Calculate totals
        $equipmentTotal = $projects->flatMap->activities
            ->where('activity', 'Equipment')
            ->sum('actual_price');

        $laborsTotal = $projects->flatMap->activities
            ->where('activity', 'Labors')
            ->sum('actual_price');

        $otherTotal = $projects->flatMap->activities
            ->whereNotIn('activity', ['Equipment', 'Labors'])
            ->sum('actual_price');

        return view('pages.report.report', compact('project', 'equipmentTotal', 'laborsTotal', 'otherTotal'));
    }
}
