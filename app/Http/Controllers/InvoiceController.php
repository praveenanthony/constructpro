<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use App\Models\ProjectActivity;

class InvoiceController extends Controller
{
    public function index($id)
    {
        $project = Project::findOrFail($id);
        return view('pages.invoice.invoive', compact('project'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amounts' => 'required|array',
            'amounts.*' => 'nullable|numeric', // allow null
            'subtotal' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'total' => 'nullable|numeric',
            'id' => 'required|exists:projects,id',
        ]);

        try {
            $project = Project::findOrFail($request->id);
            $projectId = $project->id; // define projectId
            $userId = $project->client_id;

            // Convert null amounts to 0
            $amounts = array_map(fn($a) => $a ?? 0, $request->amounts);
            $subtotal = array_sum($amounts);
            $discount = $request->discount ?? 0;
            $total = $subtotal - $discount;

            // Generate a unique invoice number
            $lastInvoice = Invoice::latest()->first();
            $nextNumber = $lastInvoice ? intval(str_replace('INV-', '', $lastInvoice->invoice_number)) + 1 : 1;
            $invoiceNumber = 'INV-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // Create invoice
            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'project_id' => $projectId,
                'client_id' => $userId,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
            ]);

            // Update project's paid amount
            $project->paid = ($project->paid ?? 0) + $total;
            $project->save();

            // Save invoice items
            foreach ($amounts as $activityId => $amount) {
                if ($amount > 0) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'activity_id' => $activityId,
                        'amount' => $amount,
                    ]);
                }
            }

            // Recalculate total invoice subtotal including this invoice
            $totalInvoiceSubtotal = $project->invoices()->sum('subtotal');

            // Check if all activities are complete
            $allActivitiesComplete = ProjectActivity::where('project_id', $projectId)
                ->get()
                ->every(fn($a) => $a->progress == 100);

            // Update project status only if all activities are complete
            // and total invoice subtotal matches contract value
            $contractValue = round((float) $project->estimated_value, 2);
            $invoiceTotal  = round((float) $totalInvoiceSubtotal, 2);

            if ($allActivitiesComplete && $contractValue <= $invoiceTotal) {
                $project->status = 'complete';
                $project->save();
            }


            return redirect()->route('print', $invoice->id);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to create invoice: ' . $e->getMessage());
        }
    }

    public function print($id)
    {
        $invoice = Invoice::findOrFail($id);

        return view('pages.invoice.print', compact('invoice'));
    }
}
