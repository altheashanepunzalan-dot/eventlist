<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();

        $eventsJson = $events->map(function ($e) {
            return [
                'id'            => $e->id,
                'title'         => $e->title,
                'category'      => $e->category,
                'categoryLabel' => $e->category_label ?? ucfirst($e->category),
                'date'          => $e->date,
                'time'          => $e->time,
                'venue'         => $e->venue,
                'organizer'     => $e->organizer,
                'capacity'      => $e->capacity,
                'registered'    => $e->registered ?? 0,
                'price'         => $e->price,
                'status'        => $e->status,
                'image_url'     => $e->image ? asset('storage/' . $e->image) : null,
            ];
        })->values();

        return view('events', compact('events', 'eventsJson'));
    }

    public function show(int $id)
    {
        $event = Event::findOrFail($id);
        return view('events.show', compact('event'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'category'  => 'required|string|max:100',
            'date'      => 'required|date',
            'time'      => 'required|string|max:100',
            'venue'     => 'required|string|max:255',
            'organizer' => 'required|string|max:255',
            'capacity'  => 'required|integer|min:1',
            'price'     => 'required|numeric|min:0',
            'status'    => 'required|in:live,open,full,soon',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    public function edit(int $id)
    {
        $event = Event::findOrFail($id);
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, int $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'category_label' => 'nullable|string|max:100',
            'date'           => 'required|date',
            'time'           => 'required|string|max:100',
            'venue'          => 'required|string|max:255',
            'organizer'      => 'required|string|max:255',
            'capacity'       => 'required|integer|min:1',
            'registered'     => 'nullable|integer|min:0',
            'price'          => 'required|numeric|min:0',
            'status'         => 'required|in:live,open,full,soon',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = null;
        } else {
            unset($validated['image']);
        }

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(int $id)
    {
        $event = Event::findOrFail($id);

        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }
}