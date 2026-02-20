<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\ChildScheduleEntry;
use Illuminate\Http\Request;

class ChildScheduleController extends Controller
{
    private array $days = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado'];
    private array $slots = [1, 2, 3];

    public function edit(Child $child)
    {
        $this->ensureParent();
        $this->authorizeChild($child);

        $entries = ChildScheduleEntry::where('child_id', $child->id)->get();
        $schedule = $this->buildSchedule($entries);
        $subjects = \App\Models\Subject::all();
        $days = [
            'lunes' => 'Lunes',
            'martes' => 'Martes',
            'miercoles' => 'Miércoles',
            'jueves' => 'Jueves',
            'viernes' => 'Viernes',
            'sabado' => 'Sábado',
        ];
        $rows = [
            ['label' => '1', 'slot' => 1],
            ['label' => '2', 'slot' => 2],
            ['label' => 'recreo'],
            ['label' => '3', 'slot' => 3],
        ];
        return view('ite.schedules.child-edit', compact('child', 'schedule', 'subjects', 'days', 'rows'));
    }

    public function update(Request $request, Child $child)
    {
        $this->ensureParent();
        $this->authorizeChild($child);

        $payload = $request->input('schedule', []);

        foreach ($this->days as $day) {
            foreach ($this->slots as $slot) {
                $subject = trim((string)($payload[$day][$slot]['subject'] ?? ''));
                $notes = trim((string)($payload[$day][$slot]['notes'] ?? ''));

                ChildScheduleEntry::updateOrCreate(
                    [
                        'child_id' => $child->id,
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

        return redirect()->route('children.schedule.edit', $child)->with('status', 'Horario actualizado.');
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
}
