<?php
namespace App\Http\Controllers;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller {
    public function index(Request $request): View {
        $query = ActivityLog::with('user');
        if ($request->search) {
            $query->where('aksi', 'like', '%'.$request->search.'%');
        }
        if ($request->user_id) $query->where('user_id', $request->user_id);
        if ($request->tanggal_dari) $query->whereDate('created_at', '>=', $request->tanggal_dari);
        if ($request->tanggal_sampai) $query->whereDate('created_at', '<=', $request->tanggal_sampai);

        $logs = $query->latest()->paginate(20)->withQueryString();
        $users = \App\Models\User::orderBy('name')->get();
        return view('activity-log.index', compact('logs', 'users'));
    }
}
