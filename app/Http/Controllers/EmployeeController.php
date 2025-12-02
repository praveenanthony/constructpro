<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    // Show all employees
    public function index(Request $request)
    {
        // Query employees with related user
        $employees = Employee::with('user');

        // 🔍 Handle search
        if ($request->filled('search')) {
            $employees->where(function ($q) use ($request) {
                $q->where('f_name', 'like', '%' . $request->search . '%')
                    ->orWhere('l_name', 'like', '%' . $request->search . '%')
                    ->orWhere('nic', 'like', '%' . $request->search . '%')
                    ->orWhereHas('user', function ($q2) use ($request) {
                        $q2->where('email', 'like', '%' . $request->search . '%');
                    });
            });
        }

        // 🔀 Handle sorting
        $sort = $request->get('sort', 'desc'); // default: desc
        $employees = $employees->orderBy('emp_id', $sort)->paginate(10);

        // ✅ Count employees by position (from users table)
        $positionCounts = DB::table('users')
            ->select('position', DB::raw('COUNT(*) as count'))
            ->whereIn('position', ['admin', 'quality_supervisor', 'supervisor'])
            ->groupBy('position')
            ->pluck('count', 'position'); // ['admin' => 5, ...]

        return view('pages.employee.employee', compact('employees', 'positionCounts'));
    }

    public function create()
    {
        return view('pages.employee.employee-create');
    }

    public function store(Request $request)
    {
        DB::beginTransaction(); // 🟢 Start transaction

        try {
            // ✅ Validate request
            $validated = $request->validate([
                // User fields
                'position'          => 'required|in:admin,quality_supervisor,supervisor',
                'email'             => 'required|email|unique:users,email',
                'password'          => 'required|string|min:6',

                // Employee fields
                'f_name'            => 'required|string|max:255',
                'l_name'            => 'required|string|max:255',
                'dob'               => 'nullable|date',
                'address'           => 'nullable|string',
                'primary_contact'   => 'required|string|max:20',
                'secondary_contact' => 'nullable|string|max:20',
                'nic'               => 'required|string|max:20|unique:employees,nic',
                'nic_address'       => 'nullable|string',
                'hire_date'         => 'nullable|date',
                'profile_img'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_front_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_back_image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // ✅ Generate employee ID
            $lastEmployee = Employee::latest('id')->first();
            $nextNumber = $lastEmployee ? ((int) str_replace('EMP_', '', $lastEmployee->emp_id)) + 1 : 1;
            $empId = 'EMP_' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // ✅ Create user
            $user = User::create([
                'position' => $validated['position'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // ✅ Handle file uploads
            $profileImgPath = $request->file('profile_img')?->store('uploads/profile', 'public');
            $nicFrontPath = $request->file('nic_front_image')?->store('uploads/nic', 'public');
            $nicBackPath = $request->file('nic_back_image')?->store('uploads/nic', 'public');

            // ✅ Create employee
            Employee::create([
                'user_id'          => $user->id,
                'emp_id'           => $empId,
                'f_name'           => $validated['f_name'],
                'l_name'           => $validated['l_name'],
                'dob'              => $validated['dob'] ?? null,
                'address'          => $validated['address'] ?? null,
                'primary_contact'  => $validated['primary_contact'],
                'secondary_contact' => $validated['secondary_contact'] ?? null,
                'nic'              => $validated['nic'],
                'nic_address'      => $validated['nic_address'] ?? null,
                'hire_date'        => $validated['hire_date'] ?? null,
                'profile_img'      => $profileImgPath,
                'nic_front_image'  => $nicFrontPath,
                'nic_back_image'   => $nicBackPath,
            ]);

            DB::commit(); // 🟢 Commit transaction

            return redirect()->back()->with('success', 'Employee and user created successfully!');
        } catch (Exception $e) {
            DB::rollBack(); // 🔴 Roll back changes if anything fails
            Log::error('Employee creation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while creating the employee.');
        }
    }

    public function view($id)
    {
        try {
            $employee = Employee::findOrFail($id); // throws ModelNotFoundException if not found

            return view('pages.employee.employee-view', compact('employee'));
        } catch (Exception $e) {
            // Catch any other unexpected errors
            return redirect()->route('employees')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            $id = $request->input('id');

            // ✅ Fetch employee along with the related user
            $employee = Employee::with('user')->findOrFail($id);
            $user = $employee->user;

            // ✅ Validate inputs
            $validated = $request->validate([
                // User fields
                'position' => 'nullable|in:admin,quality_supervisor,supervisor',
                'email' => 'nullable|email|unique:users,email,' . $user->id,

                // Employee fields
                'f_name' => 'required|string|max:255',
                'l_name' => 'required|string|max:255',
                'dob' => 'nullable|date',
                'address' => 'nullable|string',
                'primary_contact' => 'nullable|string|max:20',
                'secondary_contact' => 'nullable|string|max:20',
                'nic' => 'nullable|string|max:20|unique:employees,nic,' . $employee->id,
                'nic_address' => 'nullable|string',
                'hire_date' => 'nullable|date',
                'profile_img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_front_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_back_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // ✅ Update User fields
            if (isset($validated['position'])) {
                $user->position = $validated['position'];
            }
            if (isset($validated['email'])) {
                $user->email = $validated['email'];
            }
            $user->save();

            // ✅ Handle file uploads for Employee
            if ($request->hasFile('profile_img')) {
                if ($employee->profile_img && Storage::disk('public')->exists($employee->profile_img)) {
                    Storage::disk('public')->delete($employee->profile_img);
                }
                $validated['profile_img'] = $request->file('profile_img')->store('uploads/profile', 'public');
            }
            if ($request->hasFile('nic_front_image')) {
                if ($employee->nic_front_image && Storage::disk('public')->exists($employee->nic_front_image)) {
                    Storage::disk('public')->delete($employee->nic_front_image);
                }
                $validated['nic_front_image'] = $request->file('nic_front_image')->store('uploads/nic', 'public');
            }
            if ($request->hasFile('nic_back_image')) {
                if ($employee->nic_back_image && Storage::disk('public')->exists($employee->nic_back_image)) {
                    Storage::disk('public')->delete($employee->nic_back_image);
                }
                $validated['nic_back_image'] = $request->file('nic_back_image')->store('uploads/nic', 'public');
            }

            // ✅ Update Employee fields
            $employee->update($validated);

            DB::commit();

            return redirect()->back()->with('success', 'Employee updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Employee update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating employee.');
        }
    }

    public function delete($id)
    {
        try {
            $employee = User::findOrFail($id);
            $employee->delete();

            return redirect()->route('employees') // change to your listing route
                ->with('success', 'Employee deleted successfully.');
        } catch (Exception $e) {
            return redirect()->route('employees')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }
}
