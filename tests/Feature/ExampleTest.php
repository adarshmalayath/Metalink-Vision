<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_and_pricing_pages_load(): void
    {
        $this->withoutVite();

        $this->get('/')->assertOk()->assertSee('Why Choose METALINK VISION?');
        $this->get('/pricing')->assertOk()->assertSee('Price on request');
        $this->get('/about')->assertOk()->assertSee('Our Core Solutions');
    }

    public function test_blog_list_and_post_pages_load(): void
    {
        $this->withoutVite();

        $this->get('/blog')->assertOk()->assertSee('aria-label="Search articles"', false);
        $this->get('/blog/ai-sales-crm')->assertOk();
        $this->get('/blog/does-not-exist')->assertNotFound();
    }

    public function test_events_page_shows_the_live_webinar(): void
    {
        $this->withoutVite();
        $this->travelTo('2026-12-11');

        $this->get('/events')->assertOk()
            ->assertSee('The Future of B2B Sales: AI-Powered CRM &amp; Marketing Automation', false)
            ->assertSee('Wednesday 16 December 2026')
            ->assertSee(\App\Data\Events::WEBINAR['register_url'])
            ->assertSee('href="'.route('events').'"', false);
    }

    public function test_webinars_page_shows_live_webinar_and_empty_on_demand(): void
    {
        $this->withoutVite();
        $this->travelTo('2026-12-11');

        $this->get('/webinars')->assertOk()
            ->assertSee('Join us live')
            ->assertSee('Reserve your free place')
            ->assertSee('No recordings yet')
            ->assertSee('href="'.route('webinars').'"', false);
    }

    public function test_webinar_shows_as_ended_after_the_date(): void
    {
        $this->withoutVite();
        $this->travelTo('2026-12-17');

        $this->get('/events')->assertOk()->assertSee('This webinar has ended.')->assertDontSee('Reserve your free place');
    }
}
