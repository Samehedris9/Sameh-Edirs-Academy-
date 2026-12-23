<?php

namespace Tests\Feature;

use Tests\TestCase;

class SpaTest extends TestCase
{
    public function test_client_routes_serve_the_arabic_rtl_shell(): void
    {
        $this->withoutVite();

        foreach (['/', '/some/client/route'] as $path) {
            $this->get($path)->assertOk()->assertSee('lang="ar"', false)->assertSee('dir="rtl"', false);
        }
    }
}
