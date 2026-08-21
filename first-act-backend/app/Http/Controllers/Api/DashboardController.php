<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'subjectCount' => Subject::count(),
            'instructorCount' => Instructor::count(),
            'roomCount' => Room::count(),
            'scheduleCount' => Schedule::count(),
            'recentSchedules' => Schedule::with(['subject', 'instructor', 'room'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
