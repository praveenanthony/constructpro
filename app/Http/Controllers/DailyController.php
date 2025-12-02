<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProjectActivity;
use App\Models\ProjectDocument;
use App\Models\ProjectDailyUpdate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DailyController extends Controller
{
    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            Log::info('Step 1: Start update');

            // 1️⃣ Validate input
            $validated = $request->validate([
                'project_id' => 'required|exists:projects,id',
                'amounts' => 'required|array',
                'amounts.*' => 'numeric|min:0',
                'progress' => 'required|array',
                'progress.*' => 'array',
                'equipment' => 'nullable|numeric|min:0',
                'status_date' => 'required|date',
                'status_file' => 'nullable|file'
            ]);
            Log::info('Step 2: Validation passed', $validated);

            $projectId = $validated['project_id'];
            $totalLabors = array_sum($validated['amounts']);
            $equipmentPrice = $validated['equipment'] ?? 0;
            Log::info("Step 3: Calculated totals - Labors: $totalLabors, Equipment: $equipmentPrice");

            // 2️⃣ Update Labors activity
            $activityLabors = ProjectActivity::where([
                ['project_id', $projectId],
                ['activity', 'Labors']
            ])->firstOrFail();
            Log::info('Step 4: Fetched Labors activity', ['id' => $activityLabors->id]);

            $activityLabors->actual_price = ($activityLabors->actual_price ?? 0) + $totalLabors;
            $activityLabors->save();
            Log::info('Step 5: Updated Labors actual_price', ['actual_price' => $activityLabors->actual_price]);

            // 3️⃣ Update Equipment activity
            $activityEquipment = ProjectActivity::where([
                ['project_id', $projectId],
                ['activity', 'Equipment']
            ])->firstOrFail();
            Log::info('Step 6: Fetched Equipment activity', ['id' => $activityEquipment->id]);

            $activityEquipment->actual_price = ($activityEquipment->actual_price ?? 0) + $equipmentPrice;
            $activityEquipment->save();
            Log::info('Step 7: Updated Equipment actual_price', ['actual_price' => $activityEquipment->actual_price]);

            // 4️⃣ Update Project actual_value
            $project = Project::findOrFail($projectId);
            $project->actual_value += $totalLabors + $equipmentPrice;
            $project->save();
            Log::info('Step 8: Updated project actual_value', ['actual_value' => $project->actual_value]);

            // 5️⃣ Update activity progress
            $milestones = [20, 40, 60, 80, 100];
            foreach ($validated['progress'] as $activityId => $checks) {
                $activity = ProjectActivity::find($activityId);
                if (!$activity) {
                    Log::warning("Activity ID $activityId not found");
                    continue;
                }

                $activityProgress = 0;
                foreach ($checks as $index => $value) {
                    if ($value === 'on' && isset($milestones[$index])) {
                        $activityProgress = $milestones[$index];
                    }
                }

                $activity->progress = $activityProgress;
                $activity->save();
                Log::info("Step 9: Updated progress for activity $activityId", ['progress' => $activityProgress]);
            }

            // 6️⃣ Handle optional file upload
            $document = null;
            if ($request->hasFile('status_file')) {
                $file = $request->file('status_file');
                $fileName = Str::uuid() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('projects/documents', $fileName, 'public');

                $document = ProjectDocument::create([
                    'project_id' => $projectId,
                    'document_name' => $file->getClientOriginalName(),
                    'document_path' => $path,
                    'document_type' => $file->getClientOriginalExtension(),
                    'document_category' => 'specification',
                    'created_by' => auth()->user()->employee->id,
                ]);
                Log::info('Step 10: Uploaded document', ['document_id' => $document->id]);
            }

            // 7️⃣ Save daily update
            ProjectDailyUpdate::create([
                'project_id' => $projectId,
                'project_documents_id' => $document->id ?? null,
                'labor_payment' => $totalLabors,
                'equipment_amount' => $equipmentPrice,
                'date' => $validated['status_date'],
            ]);
            Log::info('Step 11: Created ProjectDailyUpdate');

            // Get total invoice subtotal safely
            $totalInvoiceSubtotal = $project->invoices?->sum('subtotal') ?? 0;

            // Check if all activities are complete
            $allActivitiesComplete = ProjectActivity::where('project_id', $projectId)
                ->get()
                ->every(fn($a) => $a->progress == 100);

            // Update project status only if all activities are complete
            // and total invoice subtotal matches contract value (or allow if no invoices)
            if ($allActivitiesComplete && $project->contract_value == $totalInvoiceSubtotal) {
                $project->status = 'complete';
                $project->save();
            }

            DB::commit();
            Log::info('Step 12: Transaction committed successfully');

            return redirect()->back()->with('success', 'Project activities updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Step 13: Transaction rolled back due to error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            // dd($e);
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }
}
