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
        $response->assertSee('Front-End Development · Web Security');
        $response->assertSee('Blue Team (Defenders)');
        $response->assertSee('OWASP-based penetration testing');
        $response->assertSee('vulnerability remediation');
        $response->assertSee('React');
        $response->assertSee('Tailwind CSS');
        $response->assertSee('Balitours landing page');
        $response->assertSee('Balitours Balingasag overview section');
        $response->assertSee('Balitours attractions and travel information section');
        $response->assertSee('Balitours assistance and footer section');
        $response->assertSee('Animal Bite Treatment Center Management System');
        $response->assertSee('System analysis · Front-end development');
        $response->assertSee('System Analyst and Front-End Developer');
        $response->assertSee('Best Capstone Project');
        $response->assertSee('Best System Analyst award');
        $response->assertSee('Next.js');
        $response->assertSee('Geospatial Mapping');
        $response->assertSee('SMS Integration');
        $response->assertSee('Have a project in mind?');
        $response->assertSee('mailto:voncedricmiranda@gmail.com');
        $response->assertDontSee('https://www.linkedin.com/');
        $response->assertDontSee('https://github.com/');
    }
}
