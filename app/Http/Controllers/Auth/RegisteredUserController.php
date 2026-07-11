<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $role = $request->query('role', User::ROLE_STUDENT);

        if (! in_array($role, [User::ROLE_STUDENT, User::ROLE_TEACHER], true)) {
            $role = User::ROLE_STUDENT;
        }

        return view('auth.register', [
            'defaultRole' => $role,
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:student,teacher'],
        ];

        if ($request->role === User::ROLE_STUDENT) {
            $rules['class_name'] = ['required', 'string', 'max:255'];
            $rules['roll_number'] = ['required', 'string', 'max:255'];
        } elseif ($request->role === User::ROLE_TEACHER) {
            $rules['employee_code'] = ['required', 'string', 'max:255'];
            $rules['department'] = ['required', 'string', 'max:255'];
        }

        $request->validate($rules);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'class_name' => $request->role === User::ROLE_STUDENT ? $request->class_name : null,
                'status' => 'pending',
                'is_active' => true,
            ]);

            if ($request->role === User::ROLE_STUDENT) {
                $user->studentProfile()->create([
                    'roll_number' => $request->roll_number,
                ]);
            } else {
                $user->teacherProfile()->create([
                    'employee_code' => $request->employee_code,
                    'department' => $request->department,
                ]);
            }

            // Generate 6-digit OTP code
            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            DB::table('email_otps')->insert([
                'email' => $user->email,
                'otp' => $otp,
                'expires_at' => now()->addMinutes(15),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Dispatch OTP Mail
            app(\App\Services\NotificationDispatchService::class)->dispatchOtpVerification($user->email, $otp);

            session(['register_email' => $user->email]);
        });

        return redirect()->route('verification.otp')->with('status', 'Verification email sent');
    }
}
