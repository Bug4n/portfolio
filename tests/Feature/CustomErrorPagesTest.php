<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class CustomErrorPagesTest extends TestCase
{
    public function test_unknown_page_returns_the_custom_not_found_screen(): void
    {
        $response = $this->get('/page-that-does-not-exist');

        $response->assertNotFound();
        $response->assertSeeText('Page not found');
        $response->assertSeeText('Return to portfolio');
    }

    public function test_unexpected_error_returns_the_custom_server_error_screen(): void
    {
        config(['app.debug' => false]);

        Route::get('/test-server-error', static function (): never {
            throw new RuntimeException('Unexpected failure.');
        });

        $response = $this->get('/test-server-error');

        $response->assertInternalServerError();
        $response->assertSeeText('Something went wrong.');
    }
}
