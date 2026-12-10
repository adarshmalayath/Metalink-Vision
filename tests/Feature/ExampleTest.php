<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_redirects_to_the_blog(): void
    {
        $this->get('/')->assertRedirect('/blog');
    }

    public function test_blog_list_and_post_pages_load(): void
    {
        $this->withoutVite();

        $this->get('/blog')->assertOk()->assertSee('aria-label="Search articles"', false);
        $this->get('/blog/ai-sales-crm')->assertOk();
        $this->get('/blog/does-not-exist')->assertNotFound();
    }
}
