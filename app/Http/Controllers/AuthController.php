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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validate form input
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. Attempt login
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Regenerate session for security
            $request->session()->regenerate();

            // Redirect to intended page or home
            return redirect()->route('dashboard')->with('success', 'Welcome back!');
        }

        // 3. Failed login
        return back()->with('error', 'Invalid email or password. Please try again.');
    }

    public function register(Request $request)
    {
        return view('auth.create');
    }

    public function create(Request $request)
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
                'email'             => 'required|email|max:150',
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

            // ✅ Create client record linked to user
            Client::create(array_merge($validated, [
                'user_id'   => $user->id,
                'client_id' => $clientId,
            ]));

            DB::commit();

            return redirect()->route('login')->with('success', 'Account created successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Client store error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while saving the client. Please try again.');
        }
    }

    public function logout()
    {
        Auth::logout(); // Log out the user

        // Invalidate and regenerate session
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}
