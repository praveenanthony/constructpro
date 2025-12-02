<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Client;
use App\Models\Project;
use App\Models\Employee;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProjectMember;
use App\Models\ProjectActivity;
use App\Models\ProjectDocument;
use App\Models\Worker;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $searchComplete = $request->input('complete_search');
        $searchOngoing  = $request->input('ongoing_search');
        $searchOverdue  = $request->input('overdue_search');

        $sort = $request->input('sort', 'desc'); // default descending

        // Completed projects
        $completes = Project::where('status', 'complete')
            ->when($searchComplete, function ($query, $searchComplete) {
                $query->where('project_name', 'like', "%{$searchComplete}%");
            })
            ->orderBy('created_at', $sort)
            ->take(5)
            ->get();

        // Ongoing projects
        $ongoing = Project::where('status', 'ongoing')
            ->when($searchOngoing, function ($query, $searchOngoing) {
                $query->where('project_name', 'like', "%{$searchOngoing}%");
            })
            ->orderBy('created_at', $sort)
            ->take(5)
            ->get();

        // Overdue projects
        $overdue = Project::where('status', 'overdue')
            ->when($searchOverdue, function ($query, $searchOverdue) {
                $query->where('project_name', 'like', "%{$searchOverdue}%");
            })
            ->orderBy('created_at', $sort)
            ->take(5)
            ->get();

        return view('pages.project.project', compact('completes', 'ongoing', 'overdue', 'sort', 'searchComplete', 'searchOngoing', 'searchOverdue'));
    }

    public function supervisor(Request $request)
    {
        $searchComplete = $request->input('complete_search');
        $searchOngoing  = $request->input('ongoing_search');
        $searchOverdue  = $request->input('overdue_search');
        $sort           = $request->input('sort', 'desc');

        $employee = auth()->user()->employee;

        // Completed projects
        $completes = $employee->projects()
            ->where('projects.status', 'complete') // specify table
            ->when($searchComplete, function ($query, $searchComplete) {
                $query->where('projects.project_name', 'like', "%{$searchComplete}%");
            })
            ->orderBy('projects.created_at', $sort)
            ->take(5)
            ->get();

        // Ongoing projects
        $ongoing = $employee->projects()
            ->where('projects.status', 'ongoing')
            ->when($searchOngoing, function ($query, $searchOngoing) {
                $query->where('projects.project_name', 'like', "%{$searchOngoing}%");
            })
            ->orderBy('projects.created_at', $sort)
            ->take(5)
            ->get();

        // Overdue projects
        $overdue = $employee->projects()
            ->where('projects.status', 'overdue')
            ->when($searchOverdue, function ($query, $searchOverdue) {
                $query->where('projects.project_name', 'like', "%{$searchOverdue}%");
            })
            ->orderBy('projects.created_at', $sort)
            ->take(5)
            ->get();

        return view('pages.project.supervisor-project', compact(
            'completes',
            'ongoing',
            'overdue',
            'sort',
            'searchComplete',
            'searchOngoing',
            'searchOverdue'
        ));
    }

    public function qualitySupervisor(Request $request)
    {
        $searchComplete = $request->input('complete_search');
        $searchOngoing  = $request->input('ongoing_search');
        $searchOverdue  = $request->input('overdue_search');
        $sort           = $request->input('sort', 'desc');

        $employee = auth()->user()->employee;

        // Completed projects
        $completes = $employee->projects()
            ->where('projects.status', 'complete') // specify table
            ->when($searchComplete, function ($query, $searchComplete) {
                $query->where('projects.project_name', 'like', "%{$searchComplete}%");
            })
            ->orderBy('projects.created_at', $sort)
            ->take(5)
            ->get();

        // Ongoing projects
        $ongoing = $employee->projects()
            ->where('projects.status', 'ongoing')
            ->when($searchOngoing, function ($query, $searchOngoing) {
                $query->where('projects.project_name', 'like', "%{$searchOngoing}%");
            })
            ->orderBy('projects.created_at', $sort)
            ->take(5)
            ->get();

        // Overdue projects
        $overdue = $employee->projects()
            ->where('projects.status', 'overdue')
            ->when($searchOverdue, function ($query, $searchOverdue) {
                $query->where('projects.project_name', 'like', "%{$searchOverdue}%");
            })
            ->orderBy('projects.created_at', $sort)
            ->take(5)
            ->get();

        return view('pages.project.qualitysupervisor-project', compact(
            'completes',
            'ongoing',
            'overdue',
            'sort',
            'searchComplete',
            'searchOngoing',
            'searchOverdue'
        ));
    }

    public function create()
    {
        $members = User::whereIn('position', ['quality_supervisor', 'supervisor'])->get();
        $clients = Client::get();
        return view('pages.project.project-create', compact('members', 'clients'));
    }

    public function store(Request $request)
    {
        // dd($request);
        // 1️⃣ Validate the request
        $request->validate([
            'project_name' => 'required|string|max:255',
            'client_name' => 'required|exists:clients,id',
            'project_type' => 'required|string|max:255',
            'project_location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'finish_date' => 'required|date|after_or_equal:start_date',
            'project_size' => 'nullable|numeric',
            'contract_value' => 'nullable|numeric',
            'members' => 'nullable|array',
            'members.*' => 'exists:employees,id',
            'activities' => 'nullable|array',
            'activities.*' => 'string|max:255',
            'documents.*' => 'nullable|file',
        ]);

        try {
            DB::beginTransaction(); // Start transaction

            // Get the last project
            $lastProject = Project::orderBy('id', 'desc')->first();

            if ($lastProject) {
                // Extract numeric part and increment
                $number = (int) str_replace('P', '', $lastProject->project_id) + 1;
                $projectId = 'P' . str_pad($number, 4, '0', STR_PAD_LEFT); // P0002, P0003...
            } else {
                // First project
                $projectId = 'P0001';
            }

            // Create project
            $project = Project::create([
                'project_id' => $projectId,
                'project_name' => $request->project_name,
                'client_id' => $request->client_name,
                'project_type' => $request->project_type,
                'project_location' => $request->project_location,
                'start_date' => $request->start_date,
                'finish_date' => $request->finish_date,
                'project_size' => $request->project_size,
                'contract_value' => $request->contract_value,
            ]);

            // 3️⃣ Attach members
            if ($request->has('members')) {
                $project->members()->attach($request->members);
            }

            // 4️⃣ Add activities
            if ($request->has('activities')) {
                foreach ($request->activities as $activity) {
                    if (!empty($activity)) {
                        $project->activities()->create(['activity' => $activity]);
                    }
                }
            }

            // 5️⃣ Upload and save documents
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $fileName = Str::uuid() . '_' . $originalName;
                    $path = $file->storeAs('projects/documents', $fileName, 'public');

                    $project->documents()->create([
                        'document_name'     => $originalName,
                        'document_path'     => $path,
                        'document_type'     => $file->extension(),
                        'document_category' => 'plan',
                        'created_by'        => auth()->user()->employee->id,
                    ]);
                }
            }

            DB::commit(); // Commit transaction

            return redirect()->back()->with('success', 'Project created successfully!');
        } catch (Exception $e) {
            // dd($e);
            DB::rollBack(); // Rollback transaction on error
            Log::error('Project creation failed: ' . $e->getMessage()); // Log the error

            return redirect()->back()->with('error', 'Failed to create project. Please try again.');
        }
    }

    public function view($id)
    {
        // Find the project by ID or throw 404
        $project = Project::with('activities')->findOrFail($id);
        $members = User::where('position', 'supervisor')
            ->orWhere('position', 'quality_supervisor')
            ->get();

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

        $progress = $otherActualCont > 0
            ? round($otherActualprogess / $otherActualCont, 2)
            : 0;

        // Return the view with totals
        return view('pages.project.project-view', compact(
            'project',
            'equipmentTotal',
            'laborsTotal',
            'otherTotal',
            'progress',
            'members'
        ));
    }

    public function memberUpdate(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        // Selected members from form (employee IDs)
        $newMembers = $request->members ?? [];

        // Existing members in DB (employee IDs)
        $oldMembers = $project->members()->pluck('employee_id')->toArray();

        // Sort both arrays for clean comparison
        sort($newMembers);
        sort($oldMembers);

        // If nothing changed, do not update DB
        if ($newMembers == $oldMembers) {
            return back()->with('info', 'No changes detected.');
        }

        // Sync new member list
        $project->members()->sync($newMembers);

        return back()->with('success', 'Team members updated successfully!');
    }

    public function supervisorView($id)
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

        $expected = $project->documents()
            ->where('document_category', 'estimated')
            ->first();
        // Return the view with totals
        return view('pages.project.supervisor-project-view', compact(
            'project',
            'equipmentTotal',
            'laborsTotal',
            'otherTotal',
            'progress',
            'expected'
        ));
    }

    public function qualitySupervisorView($id)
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

        $expected = $project->documents()
            ->where('document_category', 'estimated')
            ->first();

        return view('pages.project.qualitysupervisor-project-view', compact(
            'project',
            'equipmentTotal',
            'laborsTotal',
            'otherTotal',
            'progress',
            'expected'
        ));
    }

    public function supervisorUpdate($id)
    {
        $project = Project::findOrFail($id);
        $workers = Worker::get();

        $date = Carbon::today()->toDateString();

        $equipmentTotal = $project->activities
            ->where('activity', 'Equipment')
            ->sum('actual_price');

        $laborsTotal = $project->activities
            ->where('activity', 'Labors')
            ->sum('actual_price');

        $otherTotal = $project->activities
            ->whereNotIn('activity', ['Equipment', 'Labors'])
            ->sum('actual_price');

        return view('pages.project.supervisor-project-update', compact('project', 'workers', 'equipmentTotal', 'laborsTotal', 'otherTotal', 'date'));
    }

    public function plan($id)
    {
        // Find the project by ID or throw a 404 error if not found
        $project = Project::findOrFail($id);

        // Return the view and pass the project data
        return view('pages.project.project-plan', compact('project'));
    }

    public function uploadEstimate(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:projects,id',
            'estimate_file' => 'required|file|mimes:xlsx,xls'
        ]);

        $user = auth()->user()->employee;

        //  Find project with activities
        $project = Project::with('activities')->findOrFail($request->id);

        //  Reset all activity prices to 0
        foreach ($project->activities as $activity) {
            $activity->update(['price' => 0]);
        }

        //  Save uploaded file
        $file = $request->file('estimate_file');
        $fileName = 'estimate_' . $project->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('public/projects/documents', $fileName); // storage/app/public/projects/documents

        //  Read Excel
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $total = 0;

        //  Skip header and process each row
        //  Skip first 13 rows and process each row starting from row 14
        foreach (array_slice($rows, 13) as $row) {
            $activityName = trim($row[0] ?? '');
            $price = (float) ($row[1] ?? 0);

            if ($activityName === '') continue;

            //  Find matching activity in this project
            $activity = $project->activities->firstWhere('activity', $activityName);

            if ($activity) {
                $activity->update(['price' => $price]);
                $total += $price;
            } else {
                Log::info("Activity not found for project {$project->id}: {$activityName}");
            }
        }

        //  Update project's estimated value
        $project->update([
            'estimated_value' => $total,
        ]);

        //  Check if estimated document exists
        $doc = $project->documents()->where('document_category', 'estimated')->first();

        if ($doc) {
            // Update existing document
            $doc->update([
                'created_by' => $user->id,
                'document_name' => 'Project Estimated',
                'document_path' => 'projects/documents/' . $fileName,
                'document_type' => $file->getClientOriginalExtension(),
            ]);
        } else {
            // Create new document
            $project->documents()->create([
                'created_by' => $user->id,
                'document_name' => 'Project Estimated',
                'document_path' => 'projects/documents/' . $fileName,
                'document_type' => $file->getClientOriginalExtension(),
                'document_category' => 'estimated',
            ]);
        }

        return back()->with('success', "Estimate uploaded successfully! Total updated: $total");
    }

    public function uploadExpenses(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:projects,id',
            'expenses_file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            DB::beginTransaction();

            $user = auth()->user()->employee;

            // 🔹 Find project with activities
            $project = Project::with('activities')->findOrFail($request->id);

            // 🔹 Save uploaded file
            $file = $request->file('expenses_file');
            $fileName = 'expenses_' . $project->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('public/projects/documents', $fileName);

            // 🔹 Read Excel file
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            $totalSpent = 0;

            // 🔹 Skip the first 13 rows and process from row 14 onward
            foreach (array_slice($rows, 13) as $row) {
                $activityName = trim($row[0] ?? '');
                $spentAmount  = (float) ($row[1] ?? 0);

                if ($activityName === '' || $spentAmount <= 0) continue;

                // 🔹 Find matching activity
                $activity = $project->activities->firstWhere('activity', $activityName);

                if ($activity) {
                    $activity->update([
                        'actual_price' => $activity->actual_price + $spentAmount,
                    ]);
                    $totalSpent += $spentAmount;
                } else {
                    Log::warning("Expense upload skipped: Activity not found for project {$project->id}: {$activityName}");
                }
            }

            // 🔹 Update project's total actual_value
            $project->update([
                'actual_value' => ($project->actual_value ?? 0) + $totalSpent,
            ]);

            // 🔹 Create document record
            $project->documents()->create([
                'created_by'        => $user->id,
                'document_name'     => 'Project Expenses ' . Carbon::today()->format('ymd'),
                'document_path'     => 'projects/documents/' . $fileName,
                'document_type'     => $file->getClientOriginalExtension(),
                'document_category' => 'actual',
            ]);

            DB::commit();

            return back()->with('success', "Expenses uploaded successfully! Total added: " . number_format($totalSpent, 2));
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Expense upload failed', [
                'error' => $e->getMessage(),
                'file' => $request->file('expenses_file')?->getClientOriginalName(),
                'project_id' => $request->id ?? 'unknown',
            ]);

            return back()->with('error', 'Failed to upload expenses. Please check your Excel file or try again later.');
        }
    }

    public function addActivity(Request $request)
    {
        try {
            // 1️⃣ Validate incoming request
            $validated = $request->validate([
                'activity_name' => 'required|string|max:255',
                'activity_price' => 'required|numeric|min:0',
                'project_id' => 'required|exists:projects,id',
            ]);

            // 2️⃣ Find the project
            $project = Project::findOrFail($validated['project_id']);

            // 3️⃣ Create a new activity
            $activity = ProjectActivity::create([
                'project_id' => $validated['project_id'],
                'activity' => $validated['activity_name'],
                'price' => $validated['activity_price'],
            ]);

            // 4️⃣ Update project estimated value and save
            $project->estimated_value += $validated['activity_price'];
            $project->save();

            // 5️⃣ Redirect back with success message
            return redirect()->back()->with('success', 'Activity added successfully!');
        } catch (Exception $e) {
            // Other errors (database, server, etc.)
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }
}
