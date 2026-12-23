<?php

namespace Tests\Feature\Api;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_reports_ok_when_database_responds(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('data.status', 'ok')
            ->assertJsonPath('data.database', 'ok')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_reports_503_without_leaking_details_when_database_fails(): void
    {
        DB::shouldReceive('select')->andThrow(new RuntimeException('password=secret host=10.0.0.1'));

        $response = $this->getJson('/api/v1/health')
            ->assertStatus(503)
            ->assertJsonPath('data.database', 'unavailable');

        $this->assertStringNotContainsString('secret', $response->getContent());
    }

    public function test_follows_requested_language(): void
    {
        $this->getJson('/api/v1/health', ['Accept-Language' => 'en'])->assertHeader('Content-Language', 'en');
        $this->getJson('/api/v1/health', ['Accept-Language' => 'ar-EG'])->assertHeader('Content-Language', 'ar');
    }

    public function test_unknown_api_path_returns_json_404(): void
    {
        $this->get('/api/v1/nope')->assertNotFound()->assertHeader('Content-Type', 'application/json');
    }

    public function test_does_not_allow_foreign_browser_origins(): void
    {
        $response = $this->getJson('/api/v1/health', ['Origin' => 'https://evil.example']);

        $this->assertNotContains($response->headers->get('Access-Control-Allow-Origin'), ['*', 'https://evil.example']);
    }
}
