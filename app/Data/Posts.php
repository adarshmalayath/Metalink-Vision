<?php

namespace App\Data;

/**
 * Static blog content. There is no database: every post lives in this array.
 * Cover images live in public/images/blog; set 'image' to swap one (any jpg/png/webp/gif/svg).
 * The featured post's full body is a Blade partial in resources/views/blog/content.
 */
class Posts
{
    public const CATEGORIES = [
        'ai-automation' => 'AI & Automation',
        'sales' => 'Sales',
        'marketing' => 'Marketing',
        'customer-stories' => 'Customer stories',
        'product-updates' => 'Product updates',
    ];

    public static function all(): array
    {
        return [
            [
                'slug' => 'ai-sales-crm',
                'image' => 'images/blog/ai-sales-crm.svg',
                'featured' => true,
                'category' => 'ai-automation',
                'title' => 'AI Sales CRM: How Artificial Intelligence Is Transforming B2B Sales and Customer Relationships',
                'excerpt' => 'Discover how AI Sales CRM helps B2B businesses automate sales, qualify leads, manage customer relationships and improve productivity with MetaLink Vision.',
                'meta_title' => 'AI Sales CRM: Transform B2B Sales with AI | MetaLink Vision',
                'author' => 'MetaLink Vision Team',
                'role' => 'Product & Growth',
                'date' => '2026-12-09',
                'read_time' => 9,
                'gradient' => 'from-[#0b6672] to-[#00383f]',
                'icon' => 'sparkle',
                'body' => 'blog.content.ai-sales-crm',
                'toc' => [
                    'what-is-ai-sales-crm' => 'What is AI Sales CRM?',
                    'why-businesses-need-it' => 'Why do businesses need AI Sales CRM?',
                    'key-features' => 'Key features of AI Sales CRM software',
                    'improves-b2b-sales' => 'How AI Sales CRM improves B2B sales',
                    'metalink-vision' => 'How MetaLink Vision helps',
                    'faq' => 'Frequently asked questions',
                    'conclusion' => 'Build smarter sales relationships',
                ],
            ],
            [
                'slug' => 'ai-lead-scoring-small-sales-teams',
                'image' => 'images/blog/ai-lead-scoring.svg',
                'category' => 'sales',
                'title' => 'How AI lead scoring helps small sales teams win bigger deals',
                'excerpt' => 'Let AI rank your pipeline, so reps spend their time on the leads most likely to close.',
                'author' => 'Priya Shah',
                'role' => 'Sales Lead',
                'date' => '2026-12-03',
                'read_time' => 6,
                'gradient' => 'from-[#0b6672] to-[#00383f]',
                'icon' => 'chart',
            ],
            [
                'slug' => 'follow-up-automations-uk-smes',
                'image' => 'images/blog/follow-up-automations.svg',
                'category' => 'ai-automation',
                'title' => '5 follow-up automations every UK SME should switch on today',
                'excerpt' => 'Simple WhatsApp, email and SMS sequences that stop warm leads going cold.',
                'author' => 'Tom Hughes',
                'role' => 'Automation Specialist',
                'date' => '2026-12-01',
                'read_time' => 5,
                'gradient' => 'from-[#0e7f8c] to-[#063f46]',
                'icon' => 'bolt',
            ],
            [
                'slug' => 'leeds-logistics-pipeline-growth',
                'image' => 'images/blog/logistics-growth.svg',
                'category' => 'customer-stories',
                'title' => 'How a Leeds logistics firm grew pipeline 38% in one quarter',
                'excerpt' => 'Brightway Freight swapped spreadsheets for MetaLink Vision and gave every rep an AI assistant.',
                'author' => 'Amira Khan',
                'role' => 'Customer Success',
                'date' => '2026-11-27',
                'read_time' => 7,
                'gradient' => 'from-[#13a3b3] to-[#0a5560]',
                'icon' => 'users',
            ],
            [
                'slug' => 'omnichannel-one-inbox',
                'image' => 'images/blog/omnichannel-inbox.svg',
                'category' => 'marketing',
                'title' => 'Omnichannel without the chaos: one inbox for every lead',
                'excerpt' => 'Bring WhatsApp, email, SMS and web forms into one timeline your whole team can see.',
                'author' => 'Lucy Brennan',
                'role' => 'Marketing Manager',
                'date' => '2026-11-24',
                'read_time' => 4,
                'gradient' => 'from-[#0b6672] to-[#00383f]',
                'icon' => 'inbox',
            ],
            [
                'slug' => 'ai-meeting-notes-update-crm',
                'image' => 'images/blog/ai-meeting-notes.svg',
                'category' => 'product-updates',
                'title' => 'New in MetaLink Vision: AI meeting notes that update your CRM for you',
                'excerpt' => 'Record, summarise and log calls automatically, with next steps sent straight to the deal.',
                'author' => 'MetaLink Vision Team',
                'role' => 'Product',
                'date' => '2026-11-20',
                'read_time' => 3,
                'gradient' => 'from-[#0e7f8c] to-[#063f46]',
                'icon' => 'sparkle',
            ],
            [
                'slug' => 'forecasting-finance-trusts',
                'image' => 'images/blog/sales-forecast.svg',
                'category' => 'sales',
                'title' => 'Forecasting that finance trusts: a guide for founders',
                'excerpt' => 'Turn messy pipeline data into a forecast your board can actually plan around.',
                'author' => 'Priya Shah',
                'role' => 'Sales Lead',
                'date' => '2026-11-17',
                'read_time' => 8,
                'gradient' => 'from-[#13a3b3] to-[#0a5560]',
                'icon' => 'chart',
            ],
        ];
    }

    public static function featured(): array
    {
        return collect(self::all())->firstWhere('featured', true);
    }

    public static function find(string $slug): ?array
    {
        return collect(self::all())->firstWhere('slug', $slug);
    }

    public static function initials(string $name): string
    {
        return collect(explode(' ', $name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
    }
}
