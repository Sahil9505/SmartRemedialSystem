@extends('layouts.admin')

@section('page_title', 'Edit Teacher')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
            <section class="rounded-[2rem] border border-white/10 bg-[radial-gradient(circle_at_top_right,_rgba(99,102,241,0.16),_transparent_34%),linear-gradient(180deg,rgba(15,23,42,0.88),rgba(2,6,23,0.96))] p-8 shadow-2xl shadow-slate-950/20 backdrop-blur-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Admin panel</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight text-white">Edit Teacher</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">Update the teacher's identity, department, and account password from one consistent admin form.</p>

                <div class="mt-8 space-y-4">
                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Current account</p>
                        <p class="mt-2 text-sm font-semibold text-white">{{ $teacher->name }} · {{ $teacher->email }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Password updates</p>
                        <p class="mt-2 text-sm font-semibold text-white">Set a new password here if you want to change the teacher's login.</p>
                    </div>
                    <div class="rounded-2xl border border-sky-500/20 bg-sky-500/10 p-4 text-sm text-sky-100">
                        Changes to email or employee code are applied immediately after saving.
                    </div>
                </div>
            </section>

            <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur xl:p-8">
                @csrf
                @method('PUT')
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-300">Teacher Name</label>
                        <input type="text" name="name" value="{{ old('name', $teacher->name) }}" placeholder="Enter full name" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/10 @error('name') border-rose-500 @else border-white/10 @enderror" />
                        @error('name')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-300">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $teacher->email) }}" placeholder="teacher@school.edu" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/10 @error('email') border-rose-500 @else border-white/10 @enderror" />
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-300">Employee Code</label>
                        <input type="text" name="employee_code" value="{{ old('employee_code', $teacher->teacherProfile?->employee_code) }}" placeholder="EMP-1024" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/10 @error('employee_code') border-rose-500 @else border-white/10 @enderror" />
                        @error('employee_code')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-300">Department</label>
                        <input type="text" name="department" value="{{ old('department', $teacher->teacherProfile?->department) }}" placeholder="Mathematics / Science / English" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/10 @error('department') border-rose-500 @else border-white/10 @enderror" />
                        @error('department')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5">
                    <label class="mb-2 block text-sm font-medium text-slate-300">New Password <span class="text-slate-500">(leave blank to keep current)</span></label>
                    <input type="password" name="password" placeholder="Enter a new password only if needed" class="w-full rounded-2xl border bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/10 @error('password') border-rose-500 @else border-white/10 @enderror" />
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5 hover:from-sky-400 hover:to-indigo-500">
                        Update Teacher
                    </button>
                    <a href="{{ route('admin.teachers.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 px-6 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/5">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
