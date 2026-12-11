<?php

namespace App\Data;

/**
 * Placeholder webinars for the /webinars page. Titles, dates and durations are sample copy.
 */
class Webinars
{
    public const TOPICS = [
        'sales' => 'Sales',
        'ai' => 'AI & Automation',
        'marketing' => 'Marketing',
        'stories' => 'Customer stories',
        'product' => 'Product',
    ];

    public const UPCOMING = [
        [
            'date' => '2026-12-15', 'time' => '12:30 PM – 1:15 PM GMT',
            'title' => 'Automating WhatsApp follow-ups without losing the human touch',
            'excerpt' => 'Build three ready-to-use sequences live, and see how MetaLink Vision decides when to hand over to a rep.',
            'host' => 'MetaLink Vision', 'role' => 'Product team',
        ],
        [
            'date' => '2027-01-12', 'time' => '1:00 PM – 2:00 PM GMT',
            'title' => 'The 2027 sales planning playbook for UK SMEs',
            'excerpt' => 'Turn last year’s pipeline data into targets, territories and a forecast you can defend.',
            'host' => 'MetaLink Vision', 'role' => 'Sales team',
        ],
        [
            'date' => '2027-01-27', 'time' => '11:00 AM – 11:45 AM GMT',
            'title' => 'AI meeting notes: from call to CRM update in 60 seconds',
            'excerpt' => 'See how meetings are recorded, summarised and logged on every call, with next steps sent straight to the deal.',
            'host' => 'MetaLink Vision', 'role' => 'Research team',
        ],
    ];

    public const ON_DEMAND = [
        ['topic' => 'sales', 'title' => 'Ditch the spreadsheets: running your pipeline in one place', 'date' => '2026-11-12', 'minutes' => 55, 'gradient' => 'from-[#0e7f8c] to-[#063f46]'],
        ['topic' => 'ai', 'title' => 'Why AI lead scoring beats gut feel (with live demo)', 'date' => '2026-10-29', 'minutes' => 48, 'gradient' => 'from-[#0b6672] to-[#00383f]'],
        ['topic' => 'marketing', 'title' => 'Omnichannel without the chaos: WhatsApp, email and SMS in one inbox', 'date' => '2026-10-14', 'minutes' => 42, 'gradient' => 'from-[#13a3b3] to-[#0a5560]'],
        ['topic' => 'sales', 'title' => 'Forecasting your board can trust: a founder’s guide', 'date' => '2026-09-24', 'minutes' => 61, 'gradient' => 'from-[#13a3b3] to-[#0a5560]'],
        ['topic' => 'stories', 'title' => 'How a Leeds logistics firm grew pipeline in one quarter', 'date' => '2026-09-10', 'minutes' => 36, 'gradient' => 'from-[#0b6672] to-[#00383f]'],
        ['topic' => 'product', 'title' => 'What’s new in MetaLink Vision: AI meeting notes and smart tasks', 'date' => '2026-08-27', 'minutes' => 27, 'gradient' => 'from-[#0e7f8c] to-[#063f46]'],
    ];
}
