<?php

namespace Tests\Feature;

use Tests\TestCase;

class PostRouteTest extends TestCase
{
    public function test_posts_index_redirects_guests_to_login(): void
    {
        $response = $this->get('/posts');

        $response->assertRedirect('/login');
    }
}
