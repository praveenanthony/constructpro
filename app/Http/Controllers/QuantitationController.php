<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class QuantitationController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::get();
        return view('pages.quantitation.quantitation', compact('projects'));
    }

    public function view($id)
    {
        // ✅ Find project or fail if not found
        $project = Project::findOrFail($id);

        // ✅ Fetch the estimated document
        $expected = $project->documents()
            ->where('document_category', 'estimated')
            ->first();

        // ✅ Pass both variables to the view
        return view('pages.quantitation.quantitation-view', compact('project', 'expected'));
    }
}
