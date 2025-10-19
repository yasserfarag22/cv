<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $cvCount = $user->cvs()->count();
        $publishedCount = $user->cvs()->where('status', 'published')->count();
        $draftCount = $user->cvs()->where('status', 'draft')->count();

        $recentCvs = $user->cvs()
            ->with('template')
            ->latest('updated_at')
            ->take(3)
            ->get();

        return view('dashboard.index', compact(
            'cvCount',
            'publishedCount',
            'draftCount',
            'recentCvs'
        ));
    }
}
