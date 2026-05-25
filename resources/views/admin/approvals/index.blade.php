@extends('layouts.admin')

@section('page_title', 'Registration Approvals')

@section('content')
    <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8" x-data="{ 
        selectedIds: [],
        selectAll: false,
        toggleSelectAll() {
            this.selectAll = !this.selectAll;
            if (this.selectAll) {
                this.selectedIds = Array.from(document.querySelectorAll('.user-checkbox')).map(el => el.value);
            } else {
                this.selectedIds = [];
            }
        },
        toggleId(id) {
            if (this.selectedIds.includes(id)) {
                this.selectedIds = this.selectedIds.filter(i => i !== id);
                this.selectAll = false;
            } else {
                this.selectedIds.push(id);
                if (this.selectedIds.length === document.querySelectorAll('.user-checkbox').length) {
                    this.selectAll = true;
                }
            }
        }
    }">
        <!-- Header -->
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Admin panel</p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">Registration Approvals</h2>
            <p class="mt-2 max-w-3xl text-sm text-slate-400">Review, approve, or reject user self-registration requests for the school workspace.</p>
        </div>

        <!-- Stats Row -->
        <div class="grid gap-4 md:grid-cols-3 mb-8">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400">Pending Approvals</p>
                    <p class="mt-2 text-3xl font-bold text-amber-400">{{ $pendingCount }}</p>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center border border-amber-500/20">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400">Approved Today</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-400">{{ $approvedTodayCount }}</p>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/20">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400">Rejected Today</p>
                    <p class="mt-2 text-3xl font-bold text-rose-400">{{ $rejectedTodayCount }}</p>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-rose-500/10 text-rose-400 flex items-center justify-center border border-rose-500/20">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-3xl border border-emerald-400/20 bg-emerald-400/10 px-5 py-4 text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-6 border-b border-white/10 pb-4">
            @foreach(['all' => 'All', 'students' => 'Students', 'teachers' => 'Teachers', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                <a 
                    href="{{ route('admin.approvals.index', ['filter' => $key]) }}" 
                    class="rounded-full px-5 py-2 text-xs font-semibold transition border {{ $filter === $key ? 'bg-sky-500 text-white border-sky-500 shadow-md shadow-sky-500/10' : 'bg-slate-950/40 text-slate-400 border-white/[0.08] hover:text-slate-200' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- Bulk Action Panel -->
        <div 
            x-show="selectedIds.length > 0" 
            x-transition
            class="mb-6 rounded-3xl border border-sky-500/30 bg-slate-950/80 p-5 flex flex-col md:flex-row items-center justify-between gap-4 shadow-xl shadow-sky-950/20"
            style="display: none;"
        >
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center h-6 w-6 text-xs font-black text-white bg-sky-500 rounded-full" x-text="selectedIds.length"></span>
                <span class="text-sm text-slate-300 font-medium">applications selected</span>
            </div>
            
            <form method="POST" action="{{ route('admin.approvals.bulk') }}" class="flex flex-col md:flex-row items-center gap-3 w-full md:w-auto">
                @csrf
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <input type="text" name="reason" placeholder="Optional reason/note for decisions" class="w-full md:w-64 rounded-xl border border-white/10 bg-slate-900/70 px-4 py-2 text-xs text-white focus:border-sky-400 focus:ring-0">
                <div class="flex gap-2 w-full md:w-auto shrink-0">
                    <button type="submit" name="action" value="approve" class="flex-1 md:flex-none rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-emerald-400">
                        Approve Selected
                    </button>
                    <button type="submit" name="action" value="reject" class="flex-1 md:flex-none rounded-xl bg-rose-500 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-rose-400">
                        Reject Selected
                    </button>
                </div>
            </form>
        </div>

        <!-- Application Queue Table -->
        <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-white/10">
                    <thead class="bg-slate-900/70">
                        <tr>
                            <th class="w-12 px-6 py-4">
                                <label class="relative flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only" :checked="selectAll" @click="toggleSelectAll()">
                                    <div class="h-5 w-5 rounded border border-white/[0.12] bg-slate-950/80 transition duration-150 flex items-center justify-center hover:border-white/20" :class="selectAll ? 'bg-sky-500 border-sky-400' : ''">
                                        <svg class="h-3 w-3 text-white scale-0 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" :class="selectAll ? 'scale-100' : ''">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </label>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Registered At</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($users as $user)
                            <tr class="hover:bg-white/5 transition duration-100">
                                <td class="px-6 py-4">
                                    <label class="relative flex items-center cursor-pointer">
                                        <input type="checkbox" value="{{ $user->id }}" class="sr-only user-checkbox" :checked="selectedIds.includes('{{ $user->id }}')" @click="toggleId('{{ $user->id }}')">
                                        <div class="h-5 w-5 rounded border border-white/[0.12] bg-slate-950/80 transition duration-150 flex items-center justify-center hover:border-white/20" :class="selectedIds.includes('{{ $user->id }}') ? 'bg-sky-500 border-sky-400' : ''">
                                            <svg class="h-3 w-3 text-white scale-0 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" :class="selectedIds.includes('{{ $user->id }}') ? 'scale-100' : ''">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    </label>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-white">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($user->role === 'student')
                                        <span class="inline-flex items-center rounded-full border border-sky-500/20 bg-sky-500/10 px-2 py-0.5 text-xs font-semibold text-sky-300">Student</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full border border-indigo-500/20 bg-indigo-500/10 px-2 py-0.5 text-xs font-semibold text-indigo-300">Teacher</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-300">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-sm text-slate-400">{{ $user->created_at?->format('M d, Y H:i') }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($user->status === 'pending')
                                        <span class="inline-flex items-center rounded-full border border-amber-500/20 bg-amber-500/10 px-2.5 py-0.5 text-xs font-semibold text-amber-300">Pending</span>
                                    @elseif ($user->status === 'active')
                                        <span class="inline-flex items-center rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2.5 py-0.5 text-xs font-semibold text-emerald-300">Approved</span>
                                    @elseif ($user->status === 'rejected')
                                        <span class="inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-2.5 py-0.5 text-xs font-semibold text-rose-300">Rejected</span>
                                    @elseif ($user->status === 'info_requested')
                                        <span class="inline-flex items-center rounded-full border border-indigo-500/20 bg-indigo-500/10 px-2.5 py-0.5 text-xs font-semibold text-indigo-300">Info Requested</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full border border-slate-500/20 bg-slate-500/10 px-2.5 py-0.5 text-xs font-semibold text-slate-300">{{ ucfirst($user->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.approvals.show', $user) }}" class="rounded-full border border-sky-400/20 bg-sky-400/10 px-3.5 py-1.5 text-xs font-semibold text-sky-300 transition hover:bg-sky-400/20" title="View Details">
                                            View Details
                                        </a>
                                        @if($user->status === 'pending' || $user->status === 'info_requested')
                                            <form method="POST" action="{{ route('admin.approvals.approve', $user) }}" class="inline">
                                                @csrf
                                                <button class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3.5 py-1.5 text-xs font-semibold text-emerald-300 transition hover:bg-emerald-400/20" type="submit" title="Approve Application">
                                                    Approve
                                                </button>
                                            </form>
                                            <button 
                                                @click="$dispatch('open-reject-modal', { id: '{{ $user->id }}', name: '{{ $user->name }}' })"
                                                class="rounded-full border border-rose-400/20 bg-rose-400/10 px-3.5 py-1.5 text-xs font-semibold text-rose-300 transition hover:bg-rose-400/20" 
                                                type="button" 
                                                title="Reject Application"
                                            >
                                                Reject
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="h-10 w-10 text-slate-500 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-sm font-semibold">No pending applications</p>
                                        <p class="text-xs text-slate-500 mt-1">There are no registration requests that match this filter.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="border-t border-white/10 px-6 py-4">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Reject Modal (Alpine.js overlay) -->
    <div 
        x-data="{ 
            open: false, 
            userId: '', 
            userName: '',
            reason: ''
        }"
        x-on:open-reject-modal.window="open = true; userId = $event.detail.id; userName = $event.detail.name; reason = ''"
        x-show="open"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto"
        style="display: none;"
    >
        <!-- Overlay -->
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" @click="open = false"></div>
 
        <!-- Content -->
        <div class="relative w-full max-w-md rounded-3xl border border-white/10 bg-slate-900 p-6 shadow-2xl transition-all z-10">
            <h3 class="text-lg font-bold text-white">Reject Application</h3>
            <p class="text-sm text-slate-400 mt-1">Please provide a reason for rejecting the registration request from <span class="font-medium text-slate-200" x-text="userName"></span>.</p>
 
            <form :action="'/admin/approvals/' + userId + '/reject'" method="POST" class="mt-4 space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Rejection Reason</label>
                    <textarea 
                        name="reason" 
                        required 
                        rows="4" 
                        class="w-full rounded-xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-rose-400 focus:ring-0"
                        placeholder="e.g. Employee code not verified with school directory."
                    ></textarea>
                </div>
 
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="open = false" class="rounded-xl border border-white/10 px-4 py-2.5 text-xs font-semibold text-slate-300 hover:bg-white/5">
                        Cancel
                    </button>
                    <button type="submit" class="rounded-xl bg-rose-500 px-4 py-2.5 text-xs font-bold text-white hover:bg-rose-400">
                        Reject Application
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
