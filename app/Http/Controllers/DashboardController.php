<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\ChildScheduleEntry;
use App\Models\Subject;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private array $days = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado'];
    private array $slots = [1, 2, 3];

    public function index(Request $request)
    {
        $user = $request->user();
        $children = collect();
        $schedules = [];

        if ($user?->role === 'parent') {
            $children = Child::where('user_id', $user->id)->orderBy('name')->get();

            foreach ($children as $child) {
                $entries = ChildScheduleEntry::where('child_id', $child->id)->get();
                $schedules[$child->id] = $this->buildSchedule($entries);
            }
        }

        // Obtener materias del usuario actual
        $subjects = collect();
        if ($user) {
            $subjects = Subject::where('user_id', $user->id)->orderBy('name')->get();
        }
        return view('dashboard', compact('children', 'schedules', 'subjects'));
    }

    private function buildSchedule($entries): array
    {
        $schedule = $this->emptySchedule();

        foreach ($entries as $entry) {
            $schedule[$entry->day][$entry->slot] = [
                'subject' => $entry->subject ?? '',
                'notes' => $entry->notes ?? '',
            ];
        }

        return $schedule;
    }

    private function emptySchedule(): array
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

        return $schedule;
    }
}
