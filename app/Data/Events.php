<?php

namespace App\Data;

/**
 * The only MetaLink Vision event for now: the live webinar announced on LinkedIn (December 2026).
 * Copy is taken from the LinkedIn post and its registration page; nothing is invented.
 */
class Events
{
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
        'register_url' => 'https://www.linkedin.com/posts/metalink-vision_livewebinar-aipoweredcrm-b2bsales-activity-7536091957530603521-LfBb',
    ];

    /** True once the webinar day has passed. */
    public static function webinarEnded(): bool
    {
        return now()->toDateString() > self::WEBINAR['date'];
    }
}
