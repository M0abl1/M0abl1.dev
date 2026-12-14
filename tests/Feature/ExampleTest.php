<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Na Vercel a APP_KEY pode faltar; a página não deve depender dela.
     */
    public function test_home_renders_without_app_key(): void
    {
        config(['app.key' => null]);
        $this->app->forgetInstance('encrypter');

        $this->get('/')->assertOk()->assertSee('Moab Lima');
    }
}
