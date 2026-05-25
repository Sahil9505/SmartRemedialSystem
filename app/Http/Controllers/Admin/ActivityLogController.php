<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityLog::query()->with('actor')->latest();

        if ($request->filled('search')) {
            $search = '%'.$request->string('search').'%';
            $query->where(function ($builder) use ($search) {
                $builder->where('action', 'like', $search)
                    ->orWhereHas('actor', fn ($q) => $q->where('name', 'like', $search));
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.activity-logs.index', [
            'logs' => $logs,
            'search' => $request->string('search')->toString(),
        ]);
    }
}
