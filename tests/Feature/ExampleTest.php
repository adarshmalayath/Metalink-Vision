<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The home page redirects to the blog.
     */
    public function test_the_home_page_redirects_to_the_blog(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/blog');
    }

    /**
     * The blog index returns a successful response.
     */
    public function test_the_blog_page_returns_a_successful_response(): void
    {
        $this->withoutVite();

        $response = $this->get('/blog');

        $response->assertStatus(200);
    }
}
