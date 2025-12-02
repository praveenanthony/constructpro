<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\ClientPasswordMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::query();

        if ($request->filled('search')) {
            $clients->where(function ($q) use ($request) {
                $q->where('f_name', 'like', '%' . $request->search . '%')
                    ->orWhere('l_name', 'like', '%' . $request->search . '%')
                    ->orWhere('nic_no', 'like', '%' . $request->search . '%');
            });
        }

        // Handle sorting
        $sort = $request->get('sort', 'asc'); // default: desc
        $clients = $clients->orderBy('client_id', $sort)->paginate(10);

        return view('pages.client.client', compact('clients'));
    }

    public function create()
    {
        return view('pages.client.client-create');
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // ✅ Validate request
            $validated = $request->validate([
                'nic_no'            => 'nullable|string|max:50',
                'f_name'            => 'required|string|max:100',
                'l_name'            => 'required|string|max:100',
                'dob'               => 'nullable|date',
                'address'           => 'nullable|string|max:255',
                'gender'            => 'nullable|in:male,female',
                'primary_contact'   => 'nullable|string|max:20',
                'secondary_contact' => 'nullable|string|max:20',
                'email'             => 'nullable|email|max:150',

                'profile_img'       => 'nullable|image|mimes:jpg,jpeg,png',
                'nic_img'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'bank_img'          => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'note'              => 'nullable|string',
            ]);

            // ✅ Create user for client
            $passwordPlain = Str::random(8);
            $passwordHash = Hash::make($passwordPlain);

            $user = User::create([
                'position' => 'client',
                'email'    => $validated['email'] ?? null,
                'password' => $passwordHash,
            ]);

            if ($user->email) {
                Mail::to($user->email)->send(new ClientPasswordMail($user->email, $passwordPlain));
            }
            // ✅ Generate client_id
            $lastClient = Client::latest('id')->first();
            $nextNumber = $lastClient ? ((int) str_replace('CLI_', '', $lastClient->client_id)) + 1 : 1;
            $clientId = 'CLI_' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // ✅ Handle file uploads
            if ($request->hasFile('profile_img')) {
                $validated['profile_img'] = $request->file('profile_img')->store('uploads/clients/profile', 'public');
            }
            if ($request->hasFile('nic_img')) {
                $validated['nic_img'] = $request->file('nic_img')->store('uploads/clients/nic', 'public');
            }
            if ($request->hasFile('bank_img')) {
                $validated['bank_img'] = $request->file('bank_img')->store('uploads/clients/bank', 'public');
            }

            // ✅ Create client record linked to user
            Client::create(array_merge($validated, [
                'user_id'   => $user->id,
                'client_id' => $clientId,
            ]));

            DB::commit();

            return redirect()->route('clients')->with('success', 'Client created successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            // dd($e);
            Log::error('Client store error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while saving the client. Please try again.');
        }
    }

    public function view($id)
    {
        try {
            $client = Client::findOrFail($id); // throws ModelNotFoundException if not found

            return view('pages.client.client-view', compact('client'));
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
            // ✅ Validate request
            $validated = $request->validate([
                'id'                => 'required|exists:clients,id',
                'nic_no'            => 'nullable|string|max:50',
                'f_name'            => 'required|string|max:100',
                'l_name'            => 'required|string|max:100',
                'dob'               => 'nullable|date',
                'address'           => 'nullable|string|max:255',
                'gender'            => 'nullable|in:male,female',
                'primary_contact'   => 'nullable|string|max:20',
                'secondary_contact' => 'nullable|string|max:20',
                'email'             => 'nullable|email|max:150',
                'profile_img'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_img'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'bank_img'          => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'note'              => 'nullable|string',
            ]);

            // ✅ Find client
            $client = Client::findOrFail($validated['id']);
            $user = $client->user; // related user

            // ✅ Update user email and send password only if email is new
            if (isset($validated['email'])) {
                if (!$user) {
                    // Create new user for client
                    $passwordPlain = Str::random(8);
                    $user = User::create([
                        'position' => 'client',
                        'email'    => $validated['email'],
                        'password' => Hash::make($passwordPlain),
                    ]);

                    // Send email with password
                    Mail::to($user->email)->send(new ClientPasswordMail($user->email, $passwordPlain));
                } else {
                    // Only update/reset password if the email has changed
                    if ($user->email !== $validated['email']) {
                        $passwordPlain = Str::random(8); // generate new password
                        $user->email = $validated['email'];
                        $user->password = Hash::make($passwordPlain); // update password
                        $user->save();

                        // Send email with new password
                        Mail::to($user->email)->send(new ClientPasswordMail($user->email, $passwordPlain));
                    }
                }
            }

            // ✅ Update client fields
            $clientFields = ['nic_no', 'f_name', 'l_name', 'dob', 'address', 'gender', 'primary_contact', 'secondary_contact', 'note'];
            foreach ($clientFields as $field) {
                if (isset($validated[$field])) {
                    $client->$field = $validated[$field];
                }
            }

            // ✅ Handle file uploads
            $fileFields = [
                'profile_img' => 'uploads/clients/profile',
                'nic_img'     => 'uploads/clients/nic',
                'bank_img'    => 'uploads/clients/bank',
            ];

            foreach ($fileFields as $field => $path) {
                if ($request->hasFile($field)) {
                    // Delete old file
                    if ($client->$field && Storage::disk('public')->exists($client->$field)) {
                        Storage::disk('public')->delete($client->$field);
                    }
                    // Store new file
                    $client->$field = $request->file($field)->store($path, 'public');
                }
            }

            $client->save();
            DB::commit();

            return redirect()->back()->with('success', 'Client updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Client update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating the client. Please try again.');
        }
    }

    public function delete($id)
    {
        try {
            $client = User::findOrFail($id);
            $client->delete();

            return redirect()->route('clients') // change to your listing route
                ->with('success', 'Client deleted successfully.');
        } catch (Exception $e) {
            return redirect()->route('clients')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function getClient($id)
    {
        $client = Client::with('user')->find($id);

        if (!$client) {
            return response()->json(['error' => 'Client not found'], 404);
        }

        return response()->json($client);
    }
}
