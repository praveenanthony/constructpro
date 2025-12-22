<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectActivity;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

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

    public function project()
    {
        $projects = Project::all();

        $pdf = Pdf::loadView('pages.report.pdf.project-report', compact('projects'));

        return $pdf->download('project-report.pdf');
    }

    public function expenses()
    {
        $expenses = ProjectActivity::all();

        $pdf = Pdf::loadView('pages.report.pdf.expenses-report', compact('expenses'));

        return $pdf->download('expenses-report.pdf');
    }

    
    public function projectView()
    {
        $projects = Project::all();

        return view('pages.report.project-report', compact('projects'));
    }

    public function expensesView()
    {
        $expenses = ProjectActivity::all();

        return view('pages.report.expenses-report', compact('expenses'));
    }
}
