<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Schedule::with(['subject', 'instructor', 'room'])
                ->orderByRaw("CASE day WHEN 'Monday' THEN 1 WHEN 'Tuesday' THEN 2 WHEN 'Wednesday' THEN 3 WHEN 'Thursday' THEN 4 WHEN 'Friday' THEN 5 WHEN 'Saturday' THEN 6 ELSE 7 END")
                ->orderBy('start_time')
                ->get()
        );
    }

    public function options(): JsonResponse
    {
        return response()->json([
            'subjects' => Subject::orderBy('code')->get(),
            'instructors' => Instructor::orderBy('name')->get(),
            'rooms' => Room::orderBy('name')->get(),
            'days' => Schedule::DAYS,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validated($request);
        $this->assertNoConflicts($validated);

        $schedule = Schedule::create($validated)->load(['subject', 'instructor', 'room']);

        return response()->json($schedule, 201);
    }

    public function show(Schedule $schedule): JsonResponse
    {
        return response()->json($schedule->load(['subject', 'instructor', 'room']));
    }

    public function update(Request $request, Schedule $schedule): JsonResponse
    {
        $validated = $this->validated($request);
        $this->assertNoConflicts($validated, $schedule->id);

        $schedule->update($validated);

        return response()->json($schedule->load(['subject', 'instructor', 'room']));
    }

    public function destroy(Schedule $schedule): JsonResponse
    {
        $schedule->delete();

        return response()->json(['message' => 'Schedule deleted.']);
    }

    private function validated(Request $request): array
    {
        $request->merge([
            'start_time' => substr((string) $request->input('start_time'), 0, 5),
            'end_time' => substr((string) $request->input('end_time'), 0, 5),
        ]);

        return $request->validate([
            'section' => ['required', 'string', 'max:50'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'instructor_id' => ['required', 'exists:instructors,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'day' => ['required', Rule::in(Schedule::DAYS)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);
    }

    private function assertNoConflicts(array $data, ?int $ignoreId = null): void
    {
        $base = Schedule::overlapping($data['day'], $data['start_time'], $data['end_time'])
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId));

        if ((clone $base)->where('room_id', $data['room_id'])->exists()) {
            throw ValidationException::withMessages([
                'room_id' => 'This room is already booked at that time.',
            ]);
        }

        if ((clone $base)->where('instructor_id', $data['instructor_id'])->exists()) {
            throw ValidationException::withMessages([
                'instructor_id' => 'This instructor already has a class at that time.',
            ]);
        }
    }
}
