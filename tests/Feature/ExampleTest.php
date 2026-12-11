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

    public function test_events_page_loads_with_filters(): void
    {
        $this->withoutVite();

        $this->get('/events')->assertOk()->assertSee('Meet the people building smarter growth')->assertSee('href="'.route('events').'"', false);
        $this->get('/events?when=past')->assertOk()->assertSee('Past events');
        $this->get('/events?type=in-person')->assertOk();
        $this->get('/events?month=2027-01')->assertOk()->assertSee('January 2027');
        $this->get('/events?month=not-a-month&type=bogus')->assertOk();
    }

    public function test_webinars_page_loads_with_topic_filter(): void
    {
        $this->withoutVite();

        $this->get('/webinars')->assertOk()->assertSee('Join us live')->assertSee('Watch whenever suits you')->assertSee('href="'.route('webinars').'"', false);
        $this->get('/webinars?topic=sales')->assertOk()->assertSee('Ditch the spreadsheets')->assertDontSee('Why AI lead scoring');
        $this->get('/webinars?topic=bogus')->assertOk();
    }
}
