<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->is_admin, 403);

        return view('admin.dashboard', [
            'userCount' => User::query()->count(),
            'loginCount' => ActivityLog::query()->where('action', 'auth.login')->count(),
            'activityCount' => ActivityLog::query()->count(),
            'pendingWithdrawalCount' => Withdrawal::query()->where('status', 'pending')->count(),
            'activities' => ActivityLog::query()->with('user')->latest('id')->paginate(50),
            'withdrawals' => Withdrawal::query()->with('user')->latest('id')->limit(20)->get(),
        ]);
    }
}
