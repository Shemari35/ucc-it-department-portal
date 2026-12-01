<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Message;
use App\Models\Staff;

class DashboardController extends Controller
{
    /**
     * Admin dashboard: headline totals, breakdowns and recent activity.
     */
    public function index()
    {
        // ---- Headline totals ----
        $totalStaff = Staff::count();
        $lecturers = Staff::where('position', 'like', '%lecturer%')->count();
        $totalCourses = Course::count();
        $totalMessages = Message::count();

        $stats = [
            'total_staff' => $totalStaff,
            'lecturers' => $lecturers,
            'support_staff' => $totalStaff - $lecturers,
            'lecturer_percent' => $totalStaff > 0 ? (int) round($lecturers / $totalStaff * 100) : 0,
            'total_courses' => $totalCourses,
            'total_credits' => (int) Course::sum('credits'),
            'total_messages' => $totalMessages,
            'messages_this_week' => Message::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        // ---- Courses by credits (how many courses are worth 1, 2, 3 or 4 credits) ----
        $creditCounts = Course::query()
            ->selectRaw('credits, COUNT(*) as total')
            ->groupBy('credits')
            ->pluck('total', 'credits');

        // Always show all values (1-3), even when a value has no courses.
        $coursesByCredits = collect([1, 2, 3])
            ->mapWithKeys(fn ($credits) => [$credits => (int) $creditCounts->get($credits, 0)]);


        // ---- Staff grouped by position ----
        $staffByPosition = Staff::query()
            ->select('position')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('position')
            ->orderByDesc('total')
            ->orderBy('position')
            ->get();

        // ---- Recent activity ----
        $recentMessages = Message::latest()->take(5)->get();
        $recentCourses = Course::latest()->take(5)->get();

        return view('dashboard', compact(
            'stats',
            'coursesByCredits',
            'staffByPosition',
            'recentMessages',
            'recentCourses'
        ));
    }
}
