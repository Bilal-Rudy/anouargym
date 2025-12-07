<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
{
    $totalMembers = Member::count();
    $newToday = Member::whereDate('created_at', today())->count();

    $latestMembers = Member::latest()->take(5)->get();

    // Expired logic
    $expiredMembers = Member::whereDate('end_date', '<=', today())
                        ->latest()
                        ->take(5)
                        ->get();

    $expiredCount = Member::whereDate('end_date', '<=', today())->count();


    return view('dashboard', compact(
        'totalMembers',
        'newToday',
        'latestMembers',
        'expiredMembers',
        'expiredCount'
    ));
}

}
