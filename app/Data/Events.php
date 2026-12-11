<?php

namespace App\Data;

/**
 * Placeholder events for the /events page. Dates, venues and numbers are sample copy until real events are scheduled.
 */
class Events
{
    public const TYPES = [
        'in-person' => 'In person',
        'online' => 'Online',
        'webinar' => 'Webinars',
    ];

    public const CITIES = ['London', 'Manchester', 'Birmingham', 'Leeds', 'Bristol', 'Edinburgh', 'Online'];

    public static function all(): array
    {
        return [
            [
                'title' => 'Webinar: Automating WhatsApp follow-ups',
                'type' => 'webinar', 'date' => '2026-12-15', 'time' => '12:30 PM – 1:15 PM GMT',
                'host' => 'Hosted by the MetaLink Vision product team', 'location' => 'Online · Free',
                'badge' => 'Free webinar', 'tone' => 'mint', 'meta' => '240 registered', 'icon' => 'chat',
                'gradient' => 'from-[#0e7f8c] to-[#063f46]',
            ],
            [
                'title' => 'AI for SME Sales: London Meetup',
                'type' => 'in-person', 'date' => '2026-12-17', 'time' => '6:00 PM – 8:30 PM GMT',
                'host' => 'Hosted by the MetaLink Vision team', 'location' => 'Shoreditch, London',
                'badge' => 'Few spots left', 'tone' => 'warn', 'meta' => '86 going', 'icon' => 'users',
                'gradient' => 'from-[#0b6672] to-[#00383f]',
            ],
            [
                'title' => 'Founders’ Breakfast: Manchester',
                'type' => 'in-person', 'date' => '2026-12-17', 'time' => '8:00 AM – 10:00 AM GMT',
                'host' => 'Hosted by MetaLink Vision and local partners', 'location' => 'Spinningfields, Manchester',
                'badge' => 'Sold out', 'tone' => 'muted', 'meta' => 'Join waitlist', 'icon' => 'building',
                'gradient' => 'from-[#5c7f84] to-[#33494d]',
            ],
            [
                'title' => 'MetaLink Vision Growth Summit 2027',
                'type' => 'in-person', 'date' => '2027-01-13', 'time' => '9:00 AM – 5:30 PM GMT',
                'host' => 'Keynotes, workshops and live demos', 'location' => 'ICC, Birmingham',
                'badge' => 'Early bird £49', 'tone' => 'mint', 'meta' => '420 going', 'icon' => 'megaphone',
                'gradient' => 'from-[#13a3b3] to-[#0a5560]',
            ],
            [
                'title' => 'Live Pipeline Clinic: bring your CRM questions',
                'type' => 'online', 'date' => '2027-01-21', 'time' => '4:00 PM – 5:00 PM GMT',
                'host' => 'Hosted by the MetaLink Vision sales team', 'location' => 'Online · MetaLink Live Studio',
                'badge' => 'Free', 'tone' => 'mint', 'meta' => '150 registered', 'icon' => 'chart',
                'gradient' => 'from-[#0b6672] to-[#00383f]',
            ],
            [
                'title' => 'Leeds SME Sales Roundtable',
                'type' => 'in-person', 'date' => '2027-02-04', 'time' => '5:30 PM – 7:30 PM GMT',
                'host' => 'Hosted by the MetaLink Vision team', 'location' => 'City Centre, Leeds',
                'badge' => 'Free', 'tone' => 'mint', 'meta' => '40 going', 'icon' => 'lightbulb',
                'gradient' => 'from-[#0e7f8c] to-[#063f46]',
            ],
            // Past
            [
                'title' => 'MetaLink Live: AI Pipeline Clinic',
                'type' => 'online', 'date' => '2026-12-07', 'time' => '6:00 PM – 7:00 PM GMT',
                'host' => 'Hosted by the MetaLink Vision sales team', 'location' => 'Online · MetaLink Live Studio',
                'badge' => 'Recording available', 'tone' => 'mint', 'meta' => '312 attended', 'icon' => 'monitor',
                'gradient' => 'from-[#13a3b3] to-[#0a5560]',
            ],
            [
                'title' => 'Bristol Growth Meetup',
                'type' => 'in-person', 'date' => '2026-11-20', 'time' => '6:00 PM – 8:00 PM GMT',
                'host' => 'Hosted by the MetaLink Vision team', 'location' => 'Harbourside, Bristol',
                'badge' => 'Ended', 'tone' => 'muted', 'meta' => '64 attended', 'icon' => 'users',
                'gradient' => 'from-[#0b6672] to-[#00383f]',
            ],
            [
                'title' => 'Edinburgh Founders’ Breakfast',
                'type' => 'in-person', 'date' => '2026-11-05', 'time' => '8:00 AM – 10:00 AM GMT',
                'host' => 'Hosted by MetaLink Vision and local partners', 'location' => 'New Town, Edinburgh',
                'badge' => 'Ended', 'tone' => 'muted', 'meta' => '38 attended', 'icon' => 'building',
                'gradient' => 'from-[#0e7f8c] to-[#063f46]',
            ],
        ];
    }
}
