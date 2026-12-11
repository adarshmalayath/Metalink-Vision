<?php

namespace App\Http\Controllers;

use App\Data\Events;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function events(Request $request)
    {
        $today = CarbonImmutable::today()->toDateString();
        $when = $request->query('when') === 'past' ? 'past' : 'upcoming';
        $type = array_key_exists((string) $request->query('type'), Events::TYPES) ? $request->query('type') : null;

        $all = collect(Events::all());
        $upcoming = $all->filter(fn ($e) => $e['date'] >= $today);

        $events = ($when === 'past' ? $all->filter(fn ($e) => $e['date'] < $today)->sortByDesc('date') : $upcoming->sortBy('date'))
            ->when($type, fn ($c) => $c->where('type', $type))
            ->groupBy('date');

        // Mini calendar: ?month=YYYY-MM, defaults to the current month.
        $month = rescue(fn () => CarbonImmutable::createFromFormat('!Y-m', (string) $request->query('month')), null, false)
            ?? CarbonImmutable::today()->startOfMonth();

        return view('events.index', [
            'events' => $events,
            'when' => $when,
            'type' => $type,
            'types' => Events::TYPES,
            'today' => CarbonImmutable::today(),
            'month' => $month,
            'eventDays' => $all->pluck('date')->unique()->all(),
            'upcomingCount' => $upcoming->count(),
            'webinar' => Events::WEBINAR,
            'ended' => Events::webinarEnded(),
        ]);
    }

    public function webinars()
    {
        return view('webinars.index', ['webinar' => Events::WEBINAR, 'ended' => Events::webinarEnded()]);
    }
}
