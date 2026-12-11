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
}
