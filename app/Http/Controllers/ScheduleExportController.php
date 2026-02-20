<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Course;
use App\Models\ChildScheduleEntry;
use App\Models\CourseScheduleEntry;
use Barryvdh\DomPDF\Facade\Pdf;

class ScheduleExportController extends Controller
{
    private array $days = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado'];
    private array $slots = [1, 2, 3];

    public function childPdf(Child $child)
    {
        $this->ensureParent();
        $this->authorizeChild($child);

        $entries = ChildScheduleEntry::where('child_id', $child->id)->get();
        $schedule = $this->buildSchedule($entries);
        $subjects = \App\Models\Subject::all();

        if (!class_exists(Pdf::class)) {
            return view('exports.child-schedule', [
                'child' => $child,
                'schedule' => $schedule,
                'subjects' => $subjects,
                'exportMode' => 'html',
            ]);
        }

        $pdf = Pdf::loadView('exports.child-schedule', compact('child', 'schedule', 'subjects'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('horario-'.$child->id.'.pdf');
    }

    public function coursePdf(Course $course)
    {
        $this->ensureTeacher();
        $this->authorizeCourse($course);

        $entries = CourseScheduleEntry::where('course_id', $course->id)->get();
        $schedule = $this->buildSchedule($entries);

        if (!class_exists(Pdf::class)) {
            return view('exports.course-schedule', [
                'course' => $course,
                'schedule' => $schedule,
                'exportMode' => 'html',
            ]);
        }

        $pdf = Pdf::loadView('exports.course-schedule', compact('course', 'schedule'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('horario-curso-'.$course->id.'.pdf');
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

    private function authorizeChild(Child $child): void
    {
        abort_unless($child->user_id === auth()->id(), 403);
    }

    private function ensureParent(): void
    {
        abort_unless(auth()->user()?->role === 'parent', 403);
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
