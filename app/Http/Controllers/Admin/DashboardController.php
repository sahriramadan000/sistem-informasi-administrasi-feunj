<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ErrorTrackingService;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalActivityLogs = AuditLog::count();
        $totalErrorLogs = count(ErrorTrackingService::getRecentErrors(14));

        return view('admin.dashboard', compact('totalUsers', 'totalActivityLogs', 'totalErrorLogs'));
    }
}
