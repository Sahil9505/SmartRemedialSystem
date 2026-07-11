<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Models\Teacher;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->where('role', User::ROLE_TEACHER)->with('teacherProfile');

        if ($request->filled('search')) {
            $search = '%'.$request->string('search').'%';
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', $search)
                    ->orWhere('email', 'like', $search);
            });
        }

        $teachers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.teachers.index', [
            'teachers' => $teachers,
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.teachers.create');
    }

    public function store(StoreTeacherRequest $request, ActivityLogService $logs)
    {
        $data = $request->validated();

        $teacher = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => User::ROLE_TEACHER,
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
            'must_change_password' => false,
            'profile_completed' => false,
        ]);

        Teacher::query()->create([
            'user_id' => $teacher->id,
            'employee_code' => $data['employee_code'],
            'department' => $data['department'] ?? null,
        ]);

        $logs->record('teacher.created', $teacher, ['email' => $teacher->email], $request);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher created successfully.');
    }

    public function edit(User $teacher): View
    {
        abort_if($teacher->role !== User::ROLE_TEACHER, 404);

        return view('admin.teachers.edit', [
            'teacher' => $teacher,
        ]);
    }

    public function update(UpdateTeacherRequest $request, User $teacher, ActivityLogService $logs)
    {
        abort_if($teacher->role !== User::ROLE_TEACHER, 404);

        $data = $request->validated();

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
            $updateData['must_change_password'] = false;
        }

        $teacher->update($updateData);

        $profile = $teacher->teacherProfile()->firstOrCreate([
            'user_id' => $teacher->id,
        ], [
            'employee_code' => $data['employee_code'],
        ]);

        $profile->update([
            'employee_code' => $data['employee_code'],
            'department' => $data['department'] ?? null,
        ]);

        $logs->record('teacher.updated', $teacher, ['email' => $teacher->email], $request);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully.');
    }



    public function destroy(User $teacher, Request $request, ActivityLogService $logs)
    {
        abort_if($teacher->role !== User::ROLE_TEACHER, 404);

        $name = $teacher->name;

        $teacher->delete();

        $logs->record('teacher.deleted', null, ['name' => $name], $request);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted successfully.');
    }

    public function deactivate(User $teacher, Request $request, ActivityLogService $logs)
    {
        abort_if($teacher->role !== User::ROLE_TEACHER, 404);

        $teacher->update(['is_active' => false]);

        $logs->record('teacher.deactivated', $teacher, ['email' => $teacher->email], $request);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deactivated successfully.');
    }

    public function resetPassword(User $teacher, Request $request, ActivityLogService $logs)
    {
        abort_if($teacher->role !== User::ROLE_TEACHER, 404);

        $temp = Str::random(10);
        $teacher->update(['password' => Hash::make($temp)]);

        $logs->record('teacher.password_reset', $teacher, ['email' => $teacher->email], $request);

        return redirect()->route('admin.teachers.index')->with('success', 'Password reset. Temporary password: ' . $temp);
    }
}