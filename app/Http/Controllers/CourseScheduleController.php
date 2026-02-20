<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseScheduleEntry;
use Illuminate\Http\Request;

class CourseScheduleController extends Controller
{
    private array $days = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado'];
    private array $slots = [1, 2, 3];

    public function edit(Course $course)
    {
        $this->ensureTeacher();
        $this->authorizeCourse($course);

        $entries = CourseScheduleEntry::where('course_id', $course->id)->get();
        $schedule = $this->buildSchedule($entries);

        return view('ite.schedules.course-edit', compact('course', 'schedule'));
    }

    public function update(Request $request, Course $course)
    {
        $this->ensureTeacher();
        $this->authorizeCourse($course);

        $payload = $request->input('schedule', []);

        foreach ($this->days as $day) {
            foreach ($this->slots as $slot) {
                $subject = trim((string)($payload[$day][$slot]['subject'] ?? ''));
                $notes = trim((string)($payload[$day][$slot]['notes'] ?? ''));

                CourseScheduleEntry::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'day' => $day,
                        'slot' => $slot,
                    ],
                    [
                        'subject' => $subject !== '' ? $subject : null,
                        'notes' => $notes !== '' ? $notes : null,
                    ]
                );
            }
        }

        return redirect()->route('courses.schedule.edit', $course)->with('status', 'Horario actualizado.');
    }

    private function buildSchedule($entries): array
    {
        $schedule = [];

        foreach ($this->days as $day) {
            foreach ($this->slots as $slot) {
                $schedule[$day][$slot] = [
                    'subject' => '',
                    'notes' => '',
                ];
            }
        }

        foreach ($entries as $entry) {
            $schedule[$entry->day][$entry->slot] = [
                'subject' => $entry->subject ?? '',
                'notes' => $entry->notes ?? '',
            ];
        }

        return $schedule;
    }

    private function authorizeCourse(Course $course): void
    {
        abort_unless($course->user_id === auth()->id(), 403);
    }

    private function ensureTeacher(): void
    {
        abort_unless(auth()->user()?->role === 'teacher', 403);
    }
}
