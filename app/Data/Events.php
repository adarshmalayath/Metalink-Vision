<?php

namespace App\Data;

/**
 * The only MetaLink Vision event for now: the live webinar announced on LinkedIn (December 2026).
 * Copy is taken from the LinkedIn post and its registration page (the Reserve link, at the user's request); nothing is invented.
 */
class Events
{
    public const TYPES = [
        'in-person' => 'In person',
        'online' => 'Online',
        'webinar' => 'Webinars',
    ];

    public const WEBINAR = [
        'title' => 'The Future of B2B Sales: AI-Powered CRM & Marketing Automation',
        'format' => 'Free live webinar',
        'date' => '2026-12-16',
        'time' => '11:00–11:45 AM (UK time)',
        'intro' => 'Find out how AI-powered CRM, sales automation and marketing tools can help your business work smarter, generate quality leads and grow faster.',
        'audience' => 'Practical insights for business owners, founders and sales & marketing professionals.',
        'seats' => 'Free registration. Limited seats available.',
        'discover' => [
            'How AI-powered CRM makes sales smarter.',
            'How to generate and qualify quality B2B leads.',
            'How sales automation saves time and improves productivity.',
            'How marketing automation drives better engagement.',
            'How to turn prospects into loyal customers.',
        ],
        'register_url' => 'https://crm.metalink.vision/forms/register/h7qjzz0rf1mqjvn8jtwzdm38szaygkxe',
    ];

    /** Every event, in the shape the /events list uses. Only the live webinar for now. */
    public static function all(): array
    {
        $w = self::WEBINAR;

        return [[
            'title' => $w['title'],
            'type' => 'webinar',
            'date' => $w['date'],
            'time' => $w['time'],
            'host' => 'Hosted by MetaLink Vision',
            'intro' => $w['intro'],
            'location' => 'Online · '.$w['format'],
            'badge' => 'Limited seats',
            'url' => $w['register_url'],
            'icon' => 'monitor',
            'gradient' => 'from-[#0e7f8c] to-[#063f46]',
        ]];
    }

    /** True once the webinar day has passed. */
    public static function webinarEnded(): bool
    {
        return now()->toDateString() > self::WEBINAR['date'];
    }
}
