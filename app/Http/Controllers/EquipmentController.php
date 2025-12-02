<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Equipment;
use Illuminate\Http\Request;
use App\Models\EquipmentName;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $equipments = Equipment::with('name'); // eager load relation

        // 🔍 Handle search filter
        if ($request->filled('search')) {
            $search = $request->get('search');

            $equipments->where(function ($query) use ($search) {
                $query->whereHas('name', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                    ->orWhere('equipment_model', 'like', "%{$search}%")
                    ->orWhere('number', 'like', "%{$search}%");
            });
        }

        // 📌 Handle sorting
        $sort = $request->get('sort', 'desc'); // default: desc
        $equipments = $equipments->orderBy('created_at', $sort)->paginate(10);

        // ✅ Calculate totals separately
        $totalValue = Equipment::sum('price'); // sum of all equipment prices
        $activeCount = Equipment::where('equipment_condition', '!=', 'Broken')->count(); // active equipment count

        return view('pages.equipment.equipment', compact('equipments', 'totalValue', 'activeCount'));
    }

    public function addName(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255|unique:equipment_name,name'
            ]);

            EquipmentName::create([
                'name' => $request->name
            ]);

            return back()->with('success', 'Equipment added successfully!');
        } catch (Exception $e) {
            // Catch any unexpected errors
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function updateName(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255'
            ]);

            $equipment = EquipmentName::findOrFail($id);
            $equipment->update([
                'name' => $request->name
            ]);

            return redirect()->back()->with('success', 'Equipment updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Something went wrong while updating the equipment. Please try again.');
        }
    }

    public function nameDelete($id)
    {
        try {
            $equipment = EquipmentName::findOrFail($id);
            $equipment->delete();

            return redirect()->back()->with('success', 'Equipment deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete equipment.');
        }
    }

    public function create()
    {
        $names = EquipmentName::get();
        return view('pages.equipment.equipment-create', compact('names'));
    }

    public function store(Request $request)
    {
        try {
            // 1. Validate input
            $request->validate([
                'equipment_name_id'   => 'required|exists:equipment_name,id',
                'equipment_model'     => 'nullable|string|max:255',
                'number'              => 'required|string|max:50|unique:equipment,number',
                'borrow_date'         => 'nullable|date',
                'price'               => 'nullable|numeric',
                'equipment_condition' => 'required|in:Excellent,Good,Poor,Broken',
                'equipment_img'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // 2. Prepare data
            $data = $request->only([
                'equipment_name_id',
                'equipment_model',
                'number',
                'borrow_date',
                'price',
                'equipment_condition'
            ]);

            // 3. Handle image upload
            if ($request->hasFile('equipment_img')) {
                $data['equipment_img'] = $request->file('equipment_img')->store('uploads/equipment', 'public');
            }

            // 4. Save equipment
            Equipment::create($data);

            return redirect()->back()->with('success', 'Equipment added successfully!');
        } catch (Exception $e) {
            Log::error('Equipment store error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while saving the equipment. Please try again.');
        }
    }

    public function view($id)
    {
        try {
            $equipment = Equipment::findOrFail($id); // throws ModelNotFoundException if not found

            $names = EquipmentName::get();

            return view('pages.equipment.equipment-view', compact('equipment', 'names'));
        } catch (Exception $e) {
            // Catch any other unexpected errors
            return redirect()->route('equipments')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function update(Request $request)
    {
        try {
            // 1. Find equipment
            $equipment = Equipment::findOrFail($request->id);

            // 2. Validate input
            $request->validate([
                'equipment_name_id'   => 'required|exists:equipment_name,id',
                'equipment_model'     => 'nullable|string|max:255',
                'number'              => 'required|string|max:50|unique:equipment,number,' . $equipment->id,
                'borrow_date'         => 'nullable|date',
                'price'               => 'nullable|numeric',
                'equipment_condition' => 'required|in:Excellent,Good,Poor,Broken',
                'equipment_img'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // 3. Update fields
            $equipment->equipment_name_id      = $request->equipment_name_id;
            $equipment->equipment_model     = $request->equipment_model;
            $equipment->number              = $request->number;
            $equipment->borrow_date         = $request->borrow_date;
            $equipment->price               = $request->price;
            $equipment->equipment_condition = $request->equipment_condition;

            // 4. Handle image upload
            if ($request->hasFile('equipment_img')) {
                // Delete old image if exists
                if ($equipment->equipment_img && Storage::disk('public')->exists($equipment->equipment_img)) {
                    Storage::disk('public')->delete($equipment->equipment_img);
                }

                // Store new image
                $equipment->equipment_img = $request->file('equipment_img')->store('uploads/equipment', 'public');
            }

            // 5. Save updates
            $equipment->save();

            return redirect()->back()->with('success', 'Equipment updated successfully!');
        } catch (Exception $e) {
            dd($e);
            Log::error('Equipment update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating the equipment. Please try again.');
        }
    }

    public function delete($id)
    {
        try {
            $equipment = Equipment::findOrFail($id);
            $equipment->delete();

            return redirect()->route('equipments') // change to your listing route
                ->with('success', 'Equipment deleted successfully.');
        } catch (Exception $e) {
            return redirect()->route('equipments')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function nameList(Request $request)
    {
        $nameLists = EquipmentName::query();

        if ($request->filled('search')) {
            $nameLists->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Handle sorting
        $sort = $request->get('sort', 'desc'); // default: desc
        $nameLists = $nameLists->orderBy('name', $sort)->paginate(10);

        return view('pages.equipment.equipment-name-list', compact('nameLists'));
    }
}
