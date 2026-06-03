<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class LandingController extends Controller
{
    public function landing()
    {
        $events = Event::orderBy('date', 'asc')->get();

        $upcomingEvents = $events
            ->filter(function ($event) {
                return $event->date >= now()->startOfDay();
            })
            ->sortBy('date')
            ->take(4)
            ->map(function ($event) {
                return [
                    'title'  => $event->title,
                    'date'   => $event->date->toDateString(),
                    'venue'  => $event->venue,
                    'status' => $event->status,
                    'time'   => $event->time,
                ];
            })
            ->values()
            ->toArray();

        $totalEvents = $events->count();

        $categoryCounts = [
            'music'    => $events->where('category', 'music')->count(),
            'tech'     => $events->where('category', 'tech')->count(),
            'arts'     => $events->where('category', 'arts')->count(),
            'food'     => $events->where('category', 'food')->count(),
            'business' => $events->where('category', 'business')->count(),
            'wellness' => $events->where('category', 'wellness')->count(),
            'sports'   => $events->where('category', 'sports')->count(),
        ];

        return view('landing', compact(
            'upcomingEvents',
            'totalEvents',
            'categoryCounts'
        ));
    }
}