<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_root_displays_the_developer_portfolio(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Building practical digital solutions for real-world problems.');
        $response->assertSee('Web developer · IT student');
        $response->assertSee('Open to internships, collaborations, and projects');
        $response->assertSee('Technical skills');
        $response->assertSee('Laravel');
        $response->assertSee('Resume coming soon');
        $response->assertSee('Balitours');
        $response->assertSee('Tourism platform');
        $response->assertSee('Technology stack');
        $response->assertSee('Project screenshots coming soon');
        $response->assertSee('Animal Bite System');
        $response->assertSee('Have a project in mind?');
        $response->assertSee('mailto:voncedricmiranda@gmail.com');
        $response->assertDontSee('https://www.linkedin.com/');
        $response->assertDontSee('https://github.com/');
    }
}
