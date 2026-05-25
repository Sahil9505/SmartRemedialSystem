@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Edit Exam')

@section('content')
<div class="space-y-4 mb-6 max-w-3xl mx-auto">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                Setup Exam
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Edit Exam details</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Modify exam parameters and configure whether it is active.</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white/5 border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl backdrop-blur max-w-3xl mx-auto">
    <form action="{{ route('teacher.exams.update', $exam) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Exam Name -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Exam Name <span class="text-red-400">*</span>
                </label>
                <input type="text" name="name" required value="{{ old('name', $exam->name) }}" placeholder="e.g. Mid-Term Semester 1" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Exam Code -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Exam Code <span class="text-red-400">*</span>
                </label>
                <input type="text" name="exam_code" required value="{{ old('exam_code', $exam->exam_code) }}" placeholder="e.g. MID_TERM_S1" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                @error('exam_code')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Max Marks -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Maximum Marks <span class="text-red-400">*</span>
                </label>
                <input type="number" name="max_marks" required min="1" step="0.5" value="{{ old('max_marks', $exam->max_marks) }}" placeholder="100" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                @error('max_marks')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Exam Date -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Exam Date
                </label>
                <input type="date" name="exam_date" value="{{ old('exam_date', $exam->exam_date ? \Carbon\Carbon::parse($exam->exam_date)->format('Y-m-d') : '') }}" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                @error('exam_date')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-slate-300 font-semibold mb-3">
                Description
            </label>
            <textarea name="description" rows="4" placeholder="Enter details or notes regarding this evaluation..." class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">{{ old('description', $exam->description) }}</textarea>
            @error('description')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Active Toggle -->
        <div class="flex items-center gap-3">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $exam->is_active) ? 'checked' : '' }} class="rounded border-white/10 bg-slate-900/70 text-sky-500 focus:ring-sky-400/20 h-5 w-5">
            <label for="is_active" class="text-slate-300 font-medium select-none">
                Mark as Active (Available for selection in marks recording)
            </label>
            @error('is_active')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('teacher.exams.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10 text-sm">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3 font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5 text-sm">
                Update Exam
            </button>
        </div>
    </form>
</div>
@endsection
