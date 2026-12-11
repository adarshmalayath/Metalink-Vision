<?php

namespace App\Data;

/**
 * About page copy, taken from https://metalink.vision/about (December 2026).
 */
class About
{
    public const MISSION = 'Help businesses stop losing opportunities and start converting more leads into customers.';

    public const CHANNELS = ['Google Search', 'LinkedIn', 'Facebook', 'WhatsApp', 'Email campaigns', 'Landing pages', 'Paid advertising'];

    public const SOLUTIONS = [
        ['users', 'AI-Powered Sales & Marketing CRM', 'Manage leads, contacts, opportunities, and customer relationships from a centralized CRM platform designed to improve productivity and increase conversions.'],
        ['megaphone', 'Marketing Automation', 'Automate email campaigns, customer journeys, lead nurturing workflows, and follow-up sequences to engage prospects at the right time with the right message.'],
        ['search', 'SEO & Marketing Intelligence', 'Monitor website performance, keyword rankings, search visibility, campaign performance, and conversion metrics to identify growth opportunities and maximize marketing ROI.'],
        ['target', 'LinkedIn Automation & Lead Generation', 'Generate qualified business leads through LinkedIn outreach automation, personalized messaging, follow-up campaigns, and engagement tracking.'],
        ['chat', 'Facebook & Social Media Marketing', 'Manage customer engagement, lead generation campaigns, and social media performance across Facebook and other digital marketing channels.'],
        ['lightbulb', 'AI Sales Intelligence', 'Use artificial intelligence to score leads, analyze customer sentiment, predict deal outcomes, identify sales opportunities, and improve decision-making.'],
        ['chart', 'Analytics & Business Reporting', 'Track sales, marketing, revenue, customer engagement, conversion rates, and business performance through real-time dashboards and actionable reports.'],
    ];

    public const PROBLEMS = [
        'Leads are not followed up quickly.',
        'Customer information is scattered across multiple systems.',
        'Marketing campaigns are not properly tracked.',
        'Sales teams lack visibility into opportunities.',
        'There is no automation for lead nurturing.',
    ];

    public const GOALS = [
        'Generate more leads',
        'Improve lead conversion rates',
        'Automate marketing campaigns',
        'Strengthen customer relationships',
        'Increase sales productivity',
        'Optimize SEO performance',
        'Scale LinkedIn and social media outreach',
        'Measure marketing and sales ROI',
    ];

    public const AUDIENCES = ['Startups', 'Small businesses', 'Sales teams', 'Marketing agencies', 'Enterprise organizations'];
}
