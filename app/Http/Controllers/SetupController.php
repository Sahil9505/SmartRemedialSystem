<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\User;
use App\Mail\WelcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class SetupController extends Controller
{
    /**
     * Show the forced password setup form.
     */
    public function showPasswordSetup()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->must_change_password) {
            return $user->profile_completed 
                ? redirect()->route('dashboard') 
                : redirect()->route('setup.profile');
        }

        // Determine if account is admin-created vs self-registered (via lack of OTP records)
        $isAdminCreated = !DB::table('email_otps')->where('email', $user->email)->exists();

        return view('setup.password', [
            'user' => $user,
            'isAdminCreated' => $isAdminCreated,
        ]);
    }

    /**
     * Update password for first-login security.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->must_change_password) {
            return redirect()->route('dashboard');
        }

        $isAdminCreated = !DB::table('email_otps')->where('email', $user->email)->exists();

        $rules = [
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/', // Must contain uppercase
                'regex:/[0-9]/', // Must contain number
            ],
        ];

        // Only enforce current password validation if NOT admin-created bypass
        if (!$isAdminCreated) {
            $rules['current_password'] = ['required', 'string', 'current_password'];
        } else {
            // Admin created: allow standard verification or bypass check
            if ($request->input('current_password') !== 'admin-bypass') {
                $rules['current_password'] = ['required', 'string', 'current_password'];
            }
        }

        $request->validate($rules, [
            'password.regex' => 'The new password must contain at least one uppercase letter and one number.',
        ]);

        $user->update([
            'password' => Hash::make($request->input('password')),
            'must_change_password' => false,
        ]);

        return redirect()->route('setup.profile')
            ->with('status', 'Password updated successfully. Please complete your profile details.');
    }

    /**
     * Show the profile setup wizard.
     */
    public function showProfileSetup()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->must_change_password) {
            return redirect()->route('setup.password');
        }

        if ($user->profile_completed) {
            return redirect()->route('dashboard');
        }

        $subjects = Subject::all();

        return view('setup.profile', [
            'user' => $user,
            'subjects' => $subjects,
        ]);
    }

    /**
     * Save profile details and mark setup complete.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->must_change_password || $user->profile_completed) {
            return redirect()->route('dashboard');
        }

        $rules = [
            'avatar' => ['nullable', 'image', 'max:2048'],
            'phone' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['required', 'date', 'before:today'],
        ];

        if ($user->isStudent()) {
            $rules['class_name'] = ['required', 'string', 'max:255'];
            $rules['section'] = ['required', 'string', 'max:255'];
            $rules['guardian_name'] = ['required', 'string', 'max:255'];
            $rules['guardian_contact'] = ['required', 'string', 'max:20'];
        } elseif ($user->isTeacher()) {
            $rules['qualifications'] = ['required', 'string', 'max:1000'];
            $rules['bio'] = ['required', 'string', 'max:1000'];
            $rules['subjects'] = ['nullable', 'array'];
            $rules['subjects.*'] = ['exists:subjects,id'];
        }

        $request->validate($rules);

        DB::transaction(function () use ($request, $user) {
            $updateData = [
                'phone' => $request->input('phone'),
                'date_of_birth' => $request->input('date_of_birth'),
                'profile_completed' => true,
            ];

            if ($request->hasFile('avatar')) {
                $path = $request->file('avatar')->store('avatars', 'public');
                $updateData['avatar_path'] = $path;
                
                if ($user->isStudent()) {
                    $user->studentProfile()->update(['photo_path' => $path]);
                }
            }

            if ($user->isStudent()) {
                $updateData['class_name'] = $request->input('class_name');
                $updateData['section'] = $request->input('section');
                $user->update($updateData);

                $user->studentProfile()->update([
                    'guardian_name' => $request->input('guardian_name'),
                    'guardian_contact' => $request->input('guardian_contact'),
                ]);
            } elseif ($user->isTeacher()) {
                $updateData['bio'] = $request->input('bio');
                $user->update($updateData);

                $user->teacherProfile()->update([
                    'qualifications' => $request->input('qualifications'),
                ]);

                if ($request->has('subjects')) {
                    // Update subject associations: clear previous and assign new
                    Subject::where('teacher_id', $user->id)
                        ->whereNotIn('id', $request->input('subjects'))
                        ->update(['teacher_id' => null]);

                    Subject::whereIn('id', $request->input('subjects'))
                        ->update(['teacher_id' => $user->id]);
                }
            } else {
                // Admin or other role
                $user->update($updateData);
            }
        });

        Mail::to($user->email)->queue(new WelcomeMail($user));

        return redirect()->route('dashboard')
            ->with('status', 'Profile completed successfully! Welcome to Uplift.');
    }
}
