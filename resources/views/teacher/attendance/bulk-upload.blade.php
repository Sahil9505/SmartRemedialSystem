@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Bulk Upload Attendance')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="space-y-2">
        <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
            Bulk Operations
        </div>
        <h1 class="text-4xl font-black tracking-tight text-white">Bulk Attendance Upload</h1>
        <p class="text-slate-400 text-sm">Upload multiple attendance records simultaneously using a formatted CSV file.</p>
    </div>

    <!-- Error/Success Alerts -->
    @if ($errors->any())
        <div class="p-4 bg-rose-500/10 border border-rose-500/20 rounded-3xl text-rose-300">
            <h3 class="font-bold flex items-center mb-2">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                Upload Validation Errors
            </h3>
            <ul class="list-disc pl-5 text-sm space-y-1 text-rose-400/90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Upload Card -->
    <div class="bg-white/5 border border-white/10 rounded-3xl p-8 shadow-2xl backdrop-blur relative overflow-hidden">
        <div class="absolute top-0 right-0 h-40 w-40 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <form action="{{ route('teacher.attendance.bulk-upload.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Template Download and CSV Info -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-4 rounded-2xl bg-slate-900/60 border border-white/5 gap-4">
                <div>
                    <h4 class="font-bold text-white text-sm">Need a template?</h4>
                    <p class="text-xs text-slate-400 mt-1">Download our formatted CSV template to ensure your upload succeeds.</p>
                </div>
                <a href="{{ route('teacher.attendance.download-template') }}" class="inline-flex items-center rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Download Template
                </a>
            </div>

            <!-- Drag & Drop Zone -->
            <div x-data="{ isDragging: false }" class="relative">
                <label 
                     for="csv_file" 
                     class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed rounded-3xl cursor-pointer transition duration-300"
                     :class="isDragging ? 'border-sky-400 bg-sky-500/5' : 'border-white/10 bg-slate-950/20 hover:bg-white/5 hover:border-white/20'"
                     @dragover.prevent="isDragging = true"
                     @dragleave.prevent="isDragging = false"
                     @drop.prevent="isDragging = false; handleDrop($event)"
                >
                     <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                         <div class="p-4 bg-sky-500/10 rounded-2xl border border-sky-500/20 mb-4 text-sky-300">
                             <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                             </svg>
                         </div>
                         <p class="mb-2 text-sm text-slate-300 font-semibold">
                             <span class="text-sky-400">Click to upload</span> or drag and drop
                         </p>
                         <p class="text-xs text-slate-500">CSV file format only (max. 4MB)</p>
                         <div id="file-selected-name" class="mt-4 hidden text-xs font-bold bg-sky-500/20 text-sky-200 border border-sky-500/30 px-3 py-1.5 rounded-full"></div>
                     </div>
                     <input id="csv_file" name="csv_file" type="file" class="hidden" accept=".csv" required onchange="handleFileSelect(this)" />
                </label>
            </div>

            <!-- CSV Formatting Guide -->
            <div class="p-5 bg-slate-900/40 rounded-2xl border border-white/5 text-xs text-slate-400 space-y-2">
                <h5 class="font-bold text-white uppercase tracking-wider mb-2">CSV Column Format Reference</h5>
                <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                    <div>
                        <span class="font-semibold text-sky-300">student_email</span>
                        <p class="mt-0.5 text-[10px] text-slate-500">Valid student email address</p>
                    </div>
                    <div>
                        <span class="font-semibold text-sky-300">subject_code</span>
                        <p class="mt-0.5 text-[10px] text-slate-500">Subject code (e.g. CS101)</p>
                    </div>
                    <div>
                        <span class="font-semibold text-sky-300">total_classes</span>
                        <p class="mt-0.5 text-[10px] text-slate-500">Total sessions held</p>
                    </div>
                    <div>
                        <span class="font-semibold text-sky-300">attended_classes</span>
                        <p class="mt-0.5 text-[10px] text-slate-500">Sessions student attended</p>
                    </div>
                    <div>
                        <span class="font-semibold text-sky-300">recorded_at</span>
                        <p class="mt-0.5 text-[10px] text-slate-500">Date (YYYY-MM-DD)</p>
                    </div>
                    <div>
                        <span class="font-semibold text-sky-300">notes</span>
                        <p class="mt-0.5 text-[10px] text-slate-500">Optional text notes (nullable)</p>
                    </div>
                </div>
            </div>

            <!-- Live Preview Section -->
            <div id="preview-section" class="hidden space-y-3">
                <h4 class="text-sm font-bold text-white flex items-center">
                    <span class="inline-block w-2.5 h-2.5 bg-sky-400 rounded-full mr-2 animate-pulse"></span>
                    Live Data Preview (First 5 rows)
                </h4>
                <div class="overflow-hidden border border-white/10 rounded-2xl bg-slate-950/40">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-900/80 border-b border-white/10 text-slate-400 font-semibold">
                                <th class="px-4 py-3">Student Email</th>
                                <th class="px-4 py-3">Subject Code</th>
                                <th class="px-4 py-3 text-center">Attended / Total</th>
                                <th class="px-4 py-3 text-center">Percentage</th>
                                <th class="px-4 py-3">Recorded At</th>
                                <th class="px-4 py-3">Notes</th>
                            </tr>
                        </thead>
                        <tbody id="preview-table-body" class="divide-y divide-white/5 text-slate-300">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/5">
                <a href="{{ route('teacher.attendance.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10 text-sm">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-sky-500 to-cyan-600 px-6 py-3 font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5 text-sm">
                    Upload Attendance
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        const fileInput = document.getElementById('csv_file');
        
        if(files.length > 0) {
            fileInput.files = files;
            handleFileSelect(fileInput);
        }
    }

    function handleFileSelect(input) {
        const fileSelectedName = document.getElementById('file-selected-name');
        const previewSection = document.getElementById('preview-section');
        const previewTableBody = document.getElementById('preview-table-body');
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            fileSelectedName.textContent = file.name + ' (' + (file.size/1024).toFixed(1) + ' KB)';
            fileSelectedName.classList.remove('hidden');
            
            // Read and parse CSV for live preview
            const reader = new FileReader();
            reader.onload = function(e) {
                const text = e.target.result;
                const lines = text.split('\n');
                
                if (lines.length > 0) {
                    const header = lines[0].split(',').map(h => h.trim().toLowerCase());
                    const rowsHtml = [];
                    
                    // Map headers to indexes
                    const emailIdx = header.indexOf('student_email');
                    const subjectIdx = header.indexOf('subject_code');
                    const totalIdx = header.indexOf('total_classes');
                    const attendedIdx = header.indexOf('attended_classes');
                    const recordedIdx = header.indexOf('recorded_at');
                    const notesIdx = header.indexOf('notes');
                    
                    // Read up to 5 data rows
                    let previewCount = 0;
                    for (let i = 1; i < lines.length && previewCount < 5; i++) {
                        const line = lines[i].trim();
                        if (!line) continue;
                        
                        const cols = line.split(',').map(c => c.trim());
                        if (cols.length < 2) continue;
                        
                        const email = cols[emailIdx] || cols[0] || '';
                        const subject = cols[subjectIdx] || cols[1] || '';
                        const total = parseInt(cols[totalIdx] || '1', 10);
                        const attended = parseInt(cols[attendedIdx] || '0', 10);
                        const recordedAt = cols[recordedIdx] || '';
                        const notes = notesIdx !== -1 ? (cols[notesIdx] || '') : '';
                        
                        const percentage = total > 0 ? ((attended / total) * 100).toFixed(1) : '0.0';
                        
                        let pctColor = 'text-rose-400';
                        if (percentage > 90) pctColor = 'text-emerald-400';
                        else if (percentage >= 75) pctColor = 'text-sky-400';
                        else if (percentage >= 50) pctColor = 'text-amber-400';
                        
                        rowsHtml.push(`
                            <tr class="hover:bg-white/5 transition">
                                <td class="px-4 py-2.5 font-medium text-white">${escapeHtml(email)}</td>
                                <td class="px-4 py-2.5">${escapeHtml(subject)}</td>
                                <td class="px-4 py-2.5 text-center text-slate-400">${attended} / ${total}</td>
                                <td class="px-4 py-2.5 text-center font-bold ${pctColor}">${percentage}%</td>
                                <td class="px-4 py-2.5 text-slate-400">${escapeHtml(recordedAt)}</td>
                                <td class="px-4 py-2.5 text-slate-400 truncate max-w-[150px]">${escapeHtml(notes) || '<span class="text-slate-600">None</span>'}</td>
                            </tr>
                        `);
                        previewCount++;
                    }
                    
                    if(rowsHtml.length > 0) {
                        previewTableBody.innerHTML = rowsHtml.join('');
                        previewSection.classList.remove('hidden');
                    } else {
                        previewSection.classList.add('hidden');
                    }
                }
            };
            reader.readAsText(file);
        } else {
            fileSelectedName.classList.add('hidden');
            previewSection.classList.add('hidden');
        }
    }

    function escapeHtml(text) {
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
</script>
@endsection
