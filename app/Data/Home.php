<?php

namespace App\Data;

/**
 * Home page copy, taken from https://metalink.vision/ (December 2026).
 */
class Home
{
    public const DEMO_URL = 'https://metalink.vision/contact?intent=demo&from=home&cta=Book%20a%20free%20demo#contact';

    public const SALES_URL = 'https://metalink.vision/contact?intent=sales&from=home&cta=Talk%20to%20sales#contact';

    public const START_URL = 'https://metalink.vision/contact?intent=demo&cta=Get%20Started%20Free#contact';

    public const VIEW_DEMO_URL = 'https://metalink.vision/contact?intent=demo&cta=View%20Demo#contact';

    public const WHY = [
        ['inbox', 'AI-Powered Lead Management', 'Capture leads from websites, ads, WhatsApp, email, and social channels. Automatically score, qualify, and prioritize prospects to improve conversion rates.'],
        ['bolt', 'Smart Sales Automation', 'Automate lead assignments, follow-ups, reminders, and pipeline workflows. Help your sales team close more deals with less manual effort.'],
        ['chat', 'Omnichannel Customer Engagement', 'Manage WhatsApp, Email, SMS, Calls, and Live Chat from one platform. Deliver seamless customer experiences across every touchpoint.'],
        ['chart', 'Real-Time Business Intelligence', 'Track sales, marketing performance, revenue, and customer engagement through powerful dashboards and actionable insights.'],
        ['lightbulb', 'AI Sales Intelligence', 'Analyze customer conversations, detect sentiment, identify objections, and predict deal outcomes with advanced AI-powered insights.'],
        ['megaphone', 'Marketing Automation & Growth Engine', 'Create automated campaigns, nurture leads, and optimize customer journeys to generate more qualified opportunities and revenue.'],
        ['flow', 'End-to-End Revenue Management', 'Manage the complete customer lifecycle from lead acquisition to deal closure, revenue tracking, and business growth.'],
    ];

    public const ECOSYSTEM = [
        ['target', 'Lead Generation', 'Attract and capture leads from multiple online and offline sources with automated data collection and tracking.'],
        ['users', 'Customer Relationship Management', 'Manage contacts, companies, opportunities, activities, and sales pipelines through a centralized CRM system.'],
        ['megaphone', 'Marketing Automation', 'Launch personalized campaigns, automate customer journeys, and nurture prospects at scale.'],
        ['lightbulb', 'AI Sales Intelligence', 'Leverage artificial intelligence to score leads, analyze customer sentiment, identify objections, predict deal outcomes, and recommend next-best actions.'],
        ['chart', 'Analytics & Reporting', 'Track every stage of your sales and marketing funnel with actionable insights and performance metrics.'],
    ];

    public const STEPS = [
        ['Capture Leads', 'Collect leads from websites, ads, social media, WhatsApp, emails, events, and referrals.'],
        ['Qualify with AI', 'Automatically score and prioritize leads based on engagement, behavior, and conversion potential.'],
        ['Automate Engagement', 'Trigger personalized follow-ups through email, WhatsApp, SMS, and other communication channels.'],
        ['Manage Opportunities', 'Track deals through every stage of the sales pipeline with complete visibility.'],
        ['Analyze Performance', 'Monitor customer interactions, campaign performance, team productivity, and revenue growth.'],
        ['Optimize Growth', 'Use AI recommendations and predictive analytics to improve conversions and maximize ROI.'],
    ];

    public const INDUSTRIES = [
        ['home', 'Real Estate', 'Manage inquiries, automate follow-ups, and convert more property leads.'],
        ['users', 'Professional Services', 'Track prospects, streamline client acquisition, and improve customer engagement.'],
        ['megaphone', 'Marketing Agencies', 'Manage campaigns, leads, reporting, and client performance from one platform.'],
        ['code', 'SaaS & Technology Companies', 'Scale customer acquisition and sales operations with AI-driven automation.'],
        ['cap', 'Education & Training', 'Simplify admissions, student engagement, and enrollment workflows.'],
        ['heart', 'Healthcare & Clinics', 'Improve patient communication, appointment management, and lead conversion.'],
        ['building', 'B2B Enterprises', 'Optimize long sales cycles with intelligent automation and predictive insights.'],
    ];

    public const RESULTS = [
        ['Faster Lead Response', 'Engage prospects instantly and never miss a sales opportunity.'],
        ['Higher Sales Productivity', 'Automate repetitive tasks and empower teams to focus on closing deals.'],
        ['Increased Conversion Rates', 'Turn more leads into customers with intelligent lead scoring and follow-ups.'],
        ['Reduced Manual Work', 'Streamline workflows through automation and centralized operations.'],
        ['Enhanced Customer Experience', 'Deliver personalized, timely, and consistent engagement across every channel.'],
        ['Improved Marketing ROI', 'Optimize campaigns, track performance, and maximize return on investment.'],
        ['Predictable Revenue Growth', 'Gain complete visibility into your pipeline, forecasts, and business performance.'],
        ['Smarter Business Decisions', 'Leverage AI insights, analytics, and real-time reporting to drive growth with confidence.'],
    ];
}
