<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityAndSeoTest extends TestCase
{
    public function test_security_headers_are_sent(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString('max-age=63072000', $response->headers->get('Strict-Transport-Security'));
        $this->assertStringContainsString("frame-ancestors 'none'", $response->headers->get('Content-Security-Policy'));
    }

    public function test_every_inline_script_carries_the_csp_nonce(): void
    {
        $response = $this->get('/')->assertOk();

        preg_match("/'nonce-([^']+)'/", $response->headers->get('Content-Security-Policy'), $match);
        $this->assertNotEmpty($match[1] ?? null, 'CSP sem nonce');

        preg_match_all('/<script\b[^>]*>/i', $response->getContent(), $tags);
        $this->assertNotEmpty($tags[0]);
        foreach ($tags[0] as $tag) {
            $this->assertStringContainsString('nonce="'.$match[1].'"', $tag, "Script sem nonce: {$tag}");
        }
    }

    public function test_nonce_changes_between_requests(): void
    {
        $first = $this->get('/')->headers->get('Content-Security-Policy');
        $this->refreshApplication();
        $second = $this->get('/')->headers->get('Content-Security-Policy');

        $this->assertNotSame($first, $second);
    }

    public function test_redirect_is_off_without_canonical_host(): void
    {
        config(['site.canonical_host' => null]);

        $this->get('https://m0abl1-dev.vercel.app/')->assertOk();
    }

    public function test_canonical_and_open_graph_use_the_site_url(): void
    {
        config(['app.url' => 'https://m0abl1.dev']);

        $this->get('/')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://m0abl1.dev/">', false)
            ->assertSee('<meta property="og:image" content="https://m0abl1.dev/og-image.png">', false)
            ->assertSee('"@type":"Person"', false);
    }

    public function test_old_hosts_redirect_permanently_to_the_main_domain(): void
    {
        config(['site.canonical_host' => 'm0abl1.dev']);

        foreach (['www.m0abl1.dev', 'm0abl1-dev.vercel.app'] as $host) {
            $this->get("https://{$host}/?ref=linkedin")
                ->assertStatus(301)
                ->assertRedirect('https://m0abl1.dev/?ref=linkedin');
        }
    }

    public function test_main_domain_and_preview_hosts_are_not_redirected(): void
    {
        config(['site.canonical_host' => 'm0abl1.dev']);

        $this->get('https://m0abl1.dev/')->assertOk();
        $this->get('https://m0abl1-dev-git-main-m0abl1.vercel.app/')->assertOk();
    }
}
