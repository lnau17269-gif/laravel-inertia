<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Dashboard', [
            'stats' => [
                'posts' => $user->posts()->count(),
                'ebooks' => $user->ebooks()->count(),
                'tutorials' => $user->tutorialSets()->count(),
            ],
            'recentPosts' => $user->posts()->latest()->limit(5)->get(['id', 'title', 'created_at']),
        ]);
    }

    public function newDashboard(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('DashboardNew', [
            'userName' => $user->name,
            'stats' => [
                'posts' => $user->posts()->count(),
                'ebooks' => $user->ebooks()->count(),
                'tutorials' => $user->tutorialSets()->count(),
            ],
            'todayFocus' => [
                'title' => 'Menyelesaikan modul baru',
                'description' => 'Lanjutkan proyek belajar dan revisi catatan hari ini.',
            ],
            'upcomingTasks' => [
                ['title' => 'Review materi Laravel', 'time' => '09.00'],
                ['title' => 'Catat insight hari ini', 'time' => '13.30'],
                ['title' => 'Tulis tutorial singkat', 'time' => '16.00'],
            ],
        ]);
    }
}
