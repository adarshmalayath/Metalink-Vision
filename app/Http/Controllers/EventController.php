<?php

namespace App\Http\Controllers;

use App\Data\Events;
use App\Data\Webinars;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function events(Request $request)
    {
        $today = CarbonImmutable::today();
        $when = $request->query('when') === 'past' ? 'past' : 'upcoming';
        $type = array_key_exists((string) $request->query('type'), Events::TYPES) ? $request->query('type') : null;

        $all = collect(Events::all());
        $upcoming = $all->filter(fn ($e) => $e['date'] >= $today->toDateString());

        $events = ($when === 'past' ? $all->filter(fn ($e) => $e['date'] < $today->toDateString())->sortByDesc('date') : $upcoming->sortBy('date'))
            ->when($type, fn ($c) => $c->where('type', $type))
            ->groupBy('date');

        // Mini calendar: ?month=YYYY-MM, defaults to the current month.
        $month = rescue(fn () => CarbonImmutable::createFromFormat('!Y-m', (string) $request->query('month')), null, false)
            ?? $today->startOfMonth();

        return view('events.index', [
            'events' => $events,
            'when' => $when,
            'type' => $type,
            'types' => Events::TYPES,
            'cities' => Events::CITIES,
            'today' => $today,
            'month' => $month,
            'eventDays' => $all->pluck('date')->unique()->all(),
            'stats' => [
                [$upcoming->count(), 'Upcoming events'],
                [$upcoming->where('type', 'in-person')->count(), 'In-person meetups'],
                [count(Events::CITIES) - 1, 'UK cities + online'],
            ],
        ]);
    }

    public function webinars(Request $request)
    {
        $topic = array_key_exists((string) $request->query('topic'), Webinars::TOPICS) ? $request->query('topic') : null;

        return view('webinars.index', [
            'upcoming' => Webinars::UPCOMING,
            'videos' => collect(Webinars::ON_DEMAND)->when($topic, fn ($c) => $c->where('topic', $topic))->values(),
            'topics' => Webinars::TOPICS,
            'topic' => $topic,
        ]);
    }
}
