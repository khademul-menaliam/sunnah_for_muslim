<?php

namespace App\Http\Controllers;

use App\Models\Hadith;
use App\Models\Suggestion;
use App\Models\Sunnah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $userCount = User::count();
        $hadithCount = Hadith::count();
        $sunnahCount = Sunnah::count();
        
        $suggestions = Suggestion::orderBy('created_at', 'desc')->paginate(10);
        
        $suggestionCount = Suggestion::count();

        return view('admin.dashboard', compact(
            'userCount',
            'hadithCount',
            'sunnahCount',
            'suggestions',
            'suggestionCount'
        ));
    }
}
