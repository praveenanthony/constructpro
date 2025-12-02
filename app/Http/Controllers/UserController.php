<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\ProjectDocument;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $userId = Auth::user()->client->id;

        $projects = Project::where('client_id', $userId)->get();
        $totalProject = $projects->count();
        $totalContract = $projects->sum('contract_value');
        $totalPaid = $projects->sum('paid');

        return view('user.pages.dashboard', compact('totalProject', 'totalContract', 'totalPaid'));
    }

    public function project(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'desc');

        $userId = Auth::user()->client->id;

        $projects = Project::where('client_id', $userId)
            ->when($search, function ($query, $search) {
                $query->where('project_name', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($q) use ($search) {
                        $q->where('l_name', 'like', "%{$search}%")
                            ->orWhere('f_name', 'like', "%{$search}%");
                    });
            })
            ->orderBy('created_at', $sort)
            ->get();

        return view('user.pages.project', compact('projects', 'search', 'sort'));
    }

    public function support()
    {
        return view('user.pages.support');
    }

    public function setting()
    {
        $user = Auth::user()->client;
        return view('user.pages.setting', compact('user'));
    }

    public function document(Request $request)
    {
        $userId = Auth::user()->client->id;

        // Get all project IDs that belong to this client
        $projectIds = Project::where('client_id', $userId)->pluck('id');

        // Start the document query
        $documents = ProjectDocument::whereIn('project_id', $projectIds)
            ->with('project'); // eager load related project

        // 🔹 Search by document name
        if ($request->filled('search')) {
            $documents->where('document_name', 'like', '%' . $request->search . '%');
        }

        // 🔹 Filter by project name
        if ($request->filled('project_name')) {
            $projectName = $request->project_name;
            $documents->whereHas('project', function ($q) use ($projectName) {
                $q->where('project_name', 'like', '%' . $projectName . '%');
            });
        }

        // 🔹 Handle sorting
        $sort = $request->get('sort', 'desc'); // default: desc
        $documents = $documents->orderBy('created_at', $sort)->paginate(10);

        return view('user.pages.document', compact('documents', 'sort'));
    }

    public function projectView($id)
    {
        // Find the project by ID or throw 404
        $project = Project::with('activities')->findOrFail($id);

        // Calculate total actual_price for different categories
        $equipmentTotal = $project->activities
            ->where('activity', 'Equipment')
            ->sum('actual_price');

        $laborsTotal = $project->activities
            ->where('activity', 'Labors')
            ->sum('actual_price');

        $otherTotal = $project->activities
            ->whereNotIn('activity', ['Equipment', 'Labors'])
            ->sum('actual_price');

        $projectCompletion = $project->activities
            ->whereNotIn('activity', ['Equipment', 'Labors']);

        $otherActualCont = $projectCompletion->count();
        $otherActualprogess = $projectCompletion->sum('progress');

        $progress = round($otherActualprogess / $otherActualCont, 2);
        // Return the view with totals
        return view('user.pages.project-view', compact(
            'project',
            'equipmentTotal',
            'laborsTotal',
            'otherTotal',
            'progress'
        ));
    }
}
