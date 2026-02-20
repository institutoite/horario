<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\Request;

class ChildController extends Controller
{
    public function index()
    {
        $this->ensureParent();

        $children = Child::where('user_id', auth()->id())->latest()->get();

        return view('ite.children.index', compact('children'));
    }

    public function create()
    {
        $this->ensureParent();

        return view('ite.children.create');
    }

    public function store(Request $request)
    {
        $this->ensureParent();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'grade' => ['required', 'string', 'max:60'],
            'section' => ['nullable', 'string', 'max:30'],
        ]);

        $data['user_id'] = auth()->id();

        Child::create($data);

        return redirect('/dashboard')->with('status', 'Hijo registrado.');
    }

    public function edit(Child $child)
    {
        $this->ensureParent();
        $this->authorizeChild($child);

        return view('ite.children.edit', compact('child'));
    }

    public function update(Request $request, Child $child)
    {
        $this->ensureParent();
        $this->authorizeChild($child);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'grade' => ['required', 'string', 'max:60'],
            'section' => ['nullable', 'string', 'max:30'],
        ]);

        $child->update($data);

        return redirect()->route('children.index')->with('status', 'Hijo actualizado.');
    }

    public function destroy(Child $child)
    {
        $this->ensureParent();
        $this->authorizeChild($child);

        $child->delete();

        return redirect('/dashboard')->with('status', 'Hijo eliminado.');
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
