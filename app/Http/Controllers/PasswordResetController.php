<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    public function showForgotForm()
    {
        try {
            return view('auth.forgot-password');
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function sendResetLink(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email'
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return back()->with('error', 'Invalid email. Please try again.');
            }

            // Generate OTP and expiry time
            $otp = rand(100000, 999999);
            $expiry = now()->addMinutes(5); // valid for 5 min

            // Save OTP to user record
            $user->otp = $otp;
            $user->otp_expires_at = $expiry;
            $user->save();

            // Reset link
            $resetLink = route('password.otp', ['email' => $user->email]);

            // Send email
            Mail::to($user->email)->send(new ResetPasswordMail($otp, $resetLink));

            return back()->with('success', 'A reset link has been sent to your email.');
        } catch (Exception $e) {
            return back()->with('error', 'Unable to send reset link. Please try again later.');
        }
    }

    public function otpView(Request $request)
    {
        try {
            $email = $request->query('email'); // get email from URL ?email=...
            return view('auth.confirmation', compact('email'));
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|digits:6'
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || $user->otp !== $request->otp) {
                return back()->with('error', 'Invalid OTP.');
            }

            if (now()->greaterThan($user->otp_expires_at)) {
                return back()->with('error', 'OTP expired. Please request a new one.');
            }

            // OTP valid → show reset password form
            return redirect()->route('password.reset.form', ['email' => $user->email]);
        } catch (Exception $e) {
            return back()->with('error', 'OTP verification failed. Please try again.');
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'otp'   => 'required|digits:6',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || $user->otp !== $request->otp) {
                return back()->with('error', 'Invalid OTP.');
            }

            if (now()->greaterThan($user->otp_expires_at)) {
                return back()->with('error', 'OTP expired. Please request a new one.');
            }

            // ✅ OTP is valid
            return redirect()->route('password.reset.form', ['email' => $user->email]);
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function resetForm(Request $request)
    {
        try {
            $email = $request->query('email');
            return view('auth.reset-password', compact('email'));
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function updatePassword(Request $request)
    {
        try {
            // Validate input
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string|min:8|confirmed', // confirmed => matches password_confirmation
            ]);

            // Find user
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return back()->with('error', 'User not found.');
            }

            // Update password
            $user->password = Hash::make($request->password);

            // Clear OTP so it cannot be reused
            $user->otp = null;
            $user->otp_expires_at = null;

            $user->save();

            return redirect()->route('login')->with('success', 'Password updated successfully. Please login with your new password.');
        } catch (Exception $e) {
            return back()->with('error', 'Unable to update password. Please try again.');
        }
    }
}
