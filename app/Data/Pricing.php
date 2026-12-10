<?php

namespace App\Data;

/**
 * Pricing plans, copied from https://metalink.vision/pricing (December 2026).
 * All plans are "Price on request", so there is no monthly/annual toggle.
 */
class Pricing
{
    public const DEMO_URL = '#'; // placeholder until this site has its own contact page

    public const SALES_URL = '#'; // placeholder until this site has its own contact page

    /** Every feature in the comparison, in the order the live site lists them. */
    public const FEATURES = [
        'capture' => 'Lead and contact capture',
        'pipeline' => 'Pipeline visibility',
        'qualification' => 'AI lead qualification',
        'followup' => 'Email, WhatsApp and SMS follow-up',
        'journeys' => 'Marketing journeys',
        'intelligence' => 'Sales intelligence and forecasting',
        'integrations' => 'Integrations agreed at setup',
        'onboarding' => 'Guided onboarding',
    ];

    public static function plans(): array
    {
        return [
            [
                'name' => 'Starter',
                'desc' => 'For small teams capturing leads and running first follow-ups.',
                'includes' => ['capture', 'pipeline', 'onboarding'],
                'highlight' => null,
                'lead' => 'Includes',
            ],
            [
                'name' => 'Growth',
                'desc' => 'For teams that need qualification, automation, and pipeline visibility.',
                'includes' => ['capture', 'pipeline', 'qualification', 'followup', 'journeys', 'onboarding'],
                'highlight' => 'Most teams start here',
                'lead' => 'Everything in Starter, plus',
            ],
            [
                'name' => 'Scale',
                'desc' => 'For organisations that want intelligence, integrations, and onboarding with our team.',
                'includes' => array_keys(self::FEATURES),
                'highlight' => null,
                'lead' => 'Everything in Growth, plus',
            ],
        ];
    }
}
