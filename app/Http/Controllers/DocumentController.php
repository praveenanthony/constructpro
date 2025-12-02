<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProjectDocument;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = ProjectDocument::query();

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

        // 🔹 Stats
        $totalDocuments = ProjectDocument::count();
        $startOfWeek = now()->startOfWeek(); // Monday
        $endOfWeek = now()->endOfWeek();     // Sunday
        $documentsThisWeek = ProjectDocument::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();

        return view('pages.document.document', compact(
            'documents',
            'totalDocuments',
            'documentsThisWeek'
        ));
    }


    public function create()
    {
        // Get logged-in user's employee info
        $employee = auth()->user()->employee;

        // Safely handle cases where employee relation might not exist
        $user = $employee
            ? $employee->f_name . ' ' . $employee->l_name
            : auth()->user()->name ?? 'Unknown User';

        // Get today's date
        $date = Carbon::today()->format('Y-m-d');

        // Fetch all projects
        $projects = Project::all();

        // Return to view
        return view('pages.document.document-create', compact('user', 'date', 'projects'));
    }

    public function store(Request $request)
    {
        try {
            // ✅ Validate request
            $validated = $request->validate([
                'project_id'         => 'required|exists:projects,id',
                'document_name'      => 'required|string|max:255',
                'document_category'  => 'required|in:plan,agreement,invoice,permit,drawing,specification',
                'document_type'      => 'nullable|string|max:100',
                'document'           => 'required|file|max:10240', // max 10MB
            ]);

            // ✅ Handle file upload
            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $originalName = $file->getClientOriginalName();
                $fileName = Str::uuid() . '_' . $originalName;
                $path = $file->storeAs('projects/documents', $fileName, 'public');
            } else {
                throw new \Exception('No document file found in the request.');
            }

            // ✅ Save to database
            ProjectDocument::create([
                'project_id'        => $validated['project_id'],
                'document_name'     => $validated['document_name'],
                'document_path'     => $path,
                'document_type'     => $file->getClientOriginalExtension(),
                'document_category' => $validated['document_category'],
                'created_by'        => auth()->user()->employee->id,
            ]);

            return redirect()->back()->with('success', 'Document uploaded successfully!');
        } catch (Exception $e) {
            // ⚠️ Log unexpected errors and show message
            Log::error('Document upload failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while uploading the document.');
        }
    }

    public function update(Request $request)
    {
        try {
            // ✅ Find existing document
            $document = ProjectDocument::findOrFail($request->id);

            // ✅ Validate input
            $validated = $request->validate([
                'project_id'        => 'required|exists:projects,id',
                'document_name'     => 'required|string|max:255',
                'document_category' => 'required|in:plan,agreement,invoice,permit,drawing,specification',
                'document_type'     => 'nullable|string|max:100',
                'document'          => 'nullable|file|max:10240', // Optional file
            ]);

            // ✅ Handle file (replace only if uploaded)
            if ($request->hasFile('document')) {
                // Delete old file if exists
                if (Storage::disk('public')->exists($document->document_path)) {
                    Storage::disk('public')->delete($document->document_path);
                }

                $file = $request->file('document');
                $originalName = $file->getClientOriginalName();
                $fileName = Str::uuid() . '_' . $originalName;
                $path = $file->storeAs('projects/documents', $fileName, 'public');

                $document->document_path = $path;
                $document->document_type = $file->getClientOriginalExtension();
            }

            // ✅ Update other fields
            $document->project_id        = $validated['project_id'];
            $document->document_name     = $validated['document_name'];
            $document->document_category = $validated['document_category'];
            $document->created_by        = auth()->user()->employee->id;
            $document->save();

            return redirect()->back()->with('success', 'Document updated successfully!');
        } catch (\Exception $e) {
            Log::error('Document update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating the document.');
        }
    }

    public function view($id)
    {
        $document = ProjectDocument::findOrFail($id);
        $projects = Project::all();

        return view('pages.document.document-view', compact('document', 'projects'));
    }

    public function delete($id)
    {
        try {
            // ✅ Find document by ID
            $document = ProjectDocument::findOrFail($id);

            // ✅ Delete file from storage (if exists)
            if (Storage::disk('public')->exists($document->document_path)) {
                Storage::disk('public')->delete($document->document_path);
            }

            // ✅ Delete record from database
            $document->delete();

            return redirect()->back()->with('success', 'Document deleted successfully!');
        } catch (Exception $e) {
            Log::error('Document delete failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while deleting the document.');
        }
    }
}
