@extends('layouts.admin')

@section('page_title', 'Edit Teacher')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Admin panel</p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">Edit Teacher</h2>
            <p class="mt-2 max-w-3xl text-sm text-slate-400">Update the selected teacher account.</p>
        </div>

        <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            @csrf
            @method('PUT')
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">Name</label>
                    <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0 @error('name') border-rose-500 @else border-white/10 @enderror" />
                    @error('name')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">Email</label>
                    <input type="email" name="email" value="{{ old('email', $teacher->email) }}" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0 @error('email') border-rose-500 @else border-white/10 @enderror" />
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">Employee Code</label>
                    <input type="text" name="employee_code" value="{{ old('employee_code', $teacher->teacherProfile?->employee_code) }}" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0 @error('employee_code') border-rose-500 @else border-white/10 @enderror" />
                    @error('employee_code')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">Department</label>
                    <input type="text" name="department" value="{{ old('department', $teacher->teacherProfile?->department) }}" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0 @error('department') border-rose-500 @else border-white/10 @enderror" />
                    @error('department')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-300">New Password (Optional)</label>
                    <input type="password" name="password" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0 @error('password') border-rose-500 @else border-white/10 @enderror" placeholder="Leave blank to keep existing password" />
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="mt-6 flex flex-wrap gap-3">
                <button type="submit" class="rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Update Teacher</button>
                <a href="{{ route('admin.teachers.index') }}" class="rounded-full border border-white/10 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/5">Cancel</a>
            </div>
        </form>
    </div>
@endsection
