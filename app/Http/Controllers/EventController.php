<?php

namespace App\Http\Controllers;

use App\Data\Events;

class EventController extends Controller
{
    public function events()
    {
        return view('events.index', ['webinar' => Events::WEBINAR, 'ended' => Events::webinarEnded()]);
    }

    public function webinars()
    {
        return view('webinars.index', ['webinar' => Events::WEBINAR, 'ended' => Events::webinarEnded()]);
    }
}
